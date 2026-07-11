<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Models\GalleryImage;
use App\Models\PressMedia;
use App\Models\PressMediaCategory;
use App\Models\Project;
use App\Models\Slider;
use App\Models\Story;
use App\Models\StoryCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class FrontendController extends Controller
{
    public function index()
    {
        $page = \App\Models\Page::with('blocks')->where('is_home', true)->where('is_active', true)->first();
        
        if ($page && $page->blocks->count() > 0) {
            return theme_view('pages.show', compact('page'));
        }

        // Fallback to legacy structure if no home page is set up
        $sliders = Slider::getActive();
        $galleryImages = GalleryImage::getActive();
        $featuredProjects = Project::where('is_featured', true)
            ->select('id', 'title', 'location', 'type', 'status', 'featured_image')
            ->latest()
            ->take(4)
            ->get();

        return theme_view('homepage.index', compact(
            'sliders',
            'galleryImages',
            'featuredProjects'
        ));
    }

    public function projects(Request $request)
    {
        // DB থেকে unique location গুলো — null/empty বাদে, sorted
        $locations = \App\Models\Project::whereNotNull('location')
            ->where('location', '!=', '')
            ->distinct()
            ->orderBy('location')
            ->pluck('location');

        // Base query
        $query = \App\Models\Project::query();

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Type filter
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Location filter
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        // সব project নিয়ে আসো (latest first)
        $projects = $query->select('id', 'title', 'location', 'type', 'status', 'featured_image')
            ->latest()
            ->paginate(12)->appends(request()->query());

        return theme_view('projects-page.index', compact('projects', 'locations'));
    }

    public function projectDetail(string $slug, int $id)
    {
        $project = Project::with([
            'amenities',
            'currentImages',
            'promoImages',
            'specifications',
            'approvals',
            'nearbyPlaces',
            'progressUpdates',
        ])->findOrFail($id);

        // Slug mismatch হলে canonical URL এ redirect করো (SEO)
        $correctSlug = Str::slug($project->title);
        if ($slug !== $correctSlug) {
            return redirect()->route('project.show', [
                'slug' => $correctSlug,
                'id'   => $project->id,
            ], 301);
        }
        return theme_view('project-details', compact('project'));
    }

    public function stories(Request $request)
    {
        $categories = StoryCategory::select('id', 'name')->orderBy('name')->get();
        $query = Story::with('category')->latest();
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        $stories = $query->paginate(9);

        return theme_view('stories', compact('stories', 'categories'));
    }

    public function pressMedia()
    {
        $featured = PressMedia::with('category')->latest()->first();
        $news     = PressMedia::with('category')
                        ->when($featured, function($query) use ($featured) {
                            $query->where('id', '!=', $featured->id);
                        })
                        ->latest()
                        ->paginate(10);
        $categories = PressMediaCategory::select('id', 'name')->get();

        return theme_view('press-media.index', compact('featured', 'news', 'categories'));
    }

    public function pressMediaCategory(Request $request, ?string $category = null)
    {
        $request->validate([
            'category' => 'nullable|integer|exists:press_media_categories,id',
        ]);

        $categories = PressMediaCategory::select('id', 'name')->get();
        $selectedCategory = $request->integer('category') ?: null;

        if (!$selectedCategory && $category) {
            $matchedCategory = $categories->first(function ($item) use ($category) {
                return Str::slug($item->name) === $category || (string) $item->id === $category;
            });
            $selectedCategory = $matchedCategory?->id;
        }

        $featured = null;

        $news = PressMedia::with('category')
            ->when($selectedCategory, function ($query) use ($selectedCategory) {
                $query->where('category_id', $selectedCategory);
            })
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        return theme_view('press-media.index', compact('featured', 'news', 'categories', 'selectedCategory'));
    }

    public function pressMediaDetails($id)
    {
        $pressMedia = PressMedia::with('category')->findOrFail($id);
        // Sidebar categories
        $categories = PressMediaCategory::select('id', 'name')->get();
        // Related articles — same category, বাদে current item, সর্বোচ্চ ৪টি
        $related = PressMedia::with('category')
            ->where('category_id', $pressMedia->category_id)
            ->where('id', '!=', $pressMedia->id)
            ->latest()
            ->take(4)
            ->get();

        return theme_view('press-media.details', compact('pressMedia', 'categories', 'related'));
    }

    public function about()
    {
        return theme_view('about.index');
    }

    public function career()
    {
        return theme_view('career.index');
    }

    public function contact()
    {
        return theme_view('contact.index');
    }

    public function sendMail(Request $request)
    {
        $request->validate([
            'name'       => 'required',
            'email'      => 'required|email',
            'subject'    => 'required',
            'message'    => 'required',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048', // Max 2MB
        ]);

        // 1. Save to Leads
        \App\Models\Lead::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'subject'    => $request->subject,
            'message'    => $request->message,
            'source'     => $request->has('project_id') ? 'Project Inquiry' : 'Contact Form',
            'project_id' => $request->project_id,
        ]);

        // 2. Send Email
        $details = [
            'name'    => $request->name,
            'email'   => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'file'    => null
        ];
        if ($request->hasFile('attachment')) {
            $details['file'] = $request->file('attachment')->getRealPath();
            $details['file_name'] = $request->file('attachment')->getClientOriginalName();
            $details['file_mime'] = $request->file('attachment')->getClientMimeType();
        }

        try {
            Mail::to(config('cms.email'))->send(new ContactMail($details));
        } catch (\Exception $e) {
            // Log email failure but continue, since lead is saved
            \Log::error('Contact form email failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Message sent successfully!');
    }

    public function sendCv(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'phone'      => 'nullable|string|max:50',
            'position'   => 'nullable|string|max:255',
            'message'    => 'nullable|string|max:5000',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx|max:4096',
            'cv'         => 'nullable|file|mimes:pdf,doc,docx|max:4096',
        ]);

        $file = $request->file('attachment') ?: $request->file('cv');

        \App\Models\Lead::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'subject'    => 'Career Application' . ($request->position ? ': ' . $request->position : ''),
            'message'    => $request->message ?: 'Career application submitted from the website.',
            'source'     => 'Career Form',
            'lead_type'  => 'career',
        ]);

        $details = [
            'name'      => $request->name,
            'email'     => $request->email,
            'subject'   => 'Career Application' . ($request->position ? ': ' . $request->position : ''),
            'message'   => trim(($request->message ?: '') . "\n\nPhone: " . ($request->phone ?: 'N/A')),
            'file'      => $file?->getRealPath(),
            'file_name' => $file?->getClientOriginalName(),
            'file_mime' => $file?->getClientMimeType(),
        ];

        try {
            Mail::to(config('cms.email'))->send(new ContactMail($details));
        } catch (\Exception $e) {
            Log::error('Career form email failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Application submitted successfully!');
    }

    public function storyDetails($id)
    {
        $story      = Story::with('category')->findOrFail($id);
        $categories = StoryCategory::select('id', 'name')->withCount('stories')->get();

        return theme_view('story.story-details', compact('story', 'categories'));
    }

    public function page($slug)
    {
        $page = \App\Models\Page::where('slug', $slug)->where('is_active', true)->firstOrFail();
        return theme_view('pages.show', compact('page'));
    }
}
