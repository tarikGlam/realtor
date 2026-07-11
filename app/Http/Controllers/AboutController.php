<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    /**
     * Display a listing of all about sections (Admin)
     * GET /admin/about
     */
    public function index()
    {
        $abouts = About::all();
        return view('admin.about.index', compact('abouts'));
    }

    /**
     * Show the form for creating a new about section
     * GET /admin/about/create
     */
    public function create()
    {
        return view('admin.about.create');
    }

    /**
     * Store a newly created about section in database
     * POST /admin/about
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'description' => 'required|string',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {

            $file = $request->file('image');

            $filename = time() . '.' . $file->getClientOriginalExtension();

            $destination = public_path('about');

            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            $file->move($destination, $filename);

            $validated['image'] = 'about/' . $filename;
        }

        if (isset($validated['features'])) {
            $validated['features'] = array_filter($validated['features']);
        }

        About::create($validated);
        return redirect()->route('about.index')->with('success', 'About section created!');
    }

    /**
     * Show the specified about section
     * GET /admin/about/{about}
     */
    public function show(About $about)
    {
        return view('admin.about.show', compact('about'));
    }

    /**
     * Show the form for editing the specified about section
     * GET /admin/about/{about}/edit
     */
    public function edit(About $about)
    {
        return view('admin.about.edit', compact('about'));
    }

    /**
     * Update the specified about section in database
     * PUT /admin/about/{about}
     */
    public function update(Request $request, About $about)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'description' => 'required|string',
            'features' => 'nullable|array',
            'features.*' => 'string|max:255',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {

            $file = $request->file('image');

            $filename = time() . '.' . $file->getClientOriginalExtension();

            $destination = public_path('about');

            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            $file->move($destination, $filename);

            $validated['image'] = 'about/' . $filename;
        }

        if (isset($validated['features'])) {
            $validated['features'] = array_filter($validated['features']);
        }

        $about->update($validated);
        return redirect()->route('about.index')->with('success', 'About section updated!');
    }

    /**
     * Remove the specified about section from database
     * DELETE /admin/about/{about}
     */
    public function destroy(About $about)
    {
        if ($about->image) {
            Storage::disk('public')->delete($about->image);
        }
        $about->delete();
        return redirect()->route('about.index')->with('success', 'About section deleted!');
    }
}
