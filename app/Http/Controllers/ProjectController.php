<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProjectController extends Controller
{
    // ══════════════════════════════════════════════════════
    //  HELPERS
    // ══════════════════════════════════════════════════════

    private function createProjectFolders(int $projectId): void
    {
        $base = public_path("project/images/{$projectId}");
        foreach (['current', 'promo', 'downloads'] as $folder) {
            $path = "{$base}/{$folder}";
            if (!File::exists($path)) {
                File::makeDirectory($path, 0755, true);
            }
        }
    }

    private function storePublicFile($file, string $dest): string
    {
        $dir = public_path($dest);
        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);
        return "{$dest}/{$filename}";
    }

    private function deletePublicFile(?string $path): void
    {
        if ($path && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }

    // ══════════════════════════════════════════════════════
    //  PROJECT CRUD
    // ══════════════════════════════════════════════════════

    public function index()
    {
        $projects = Project::withCount('amenities')->latest()->paginate(12);
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        $amenityTemplates = Amenity::orderBy('title')->get();
        return view('admin.projects.create', compact('amenityTemplates'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'status'           => 'required|in:upcoming,ongoing,completed',
            'type'             => 'nullable|string|max:100',
            'location'         => 'nullable|string|max:255',
            'address'          => 'nullable|string|max:500',
            'land_area'        => 'nullable|string|max:100',
            'elevator'         => 'nullable|string|max:100',
            'stair'            => 'nullable|string|max:100',
            'consultant'       => 'nullable|string|max:255',
            'video'            => 'nullable|string|max:500',
            'details'          => 'nullable|string',
            'is_featured'      => 'nullable|boolean',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords'    => 'nullable|string',
            'hero_image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'featured_image'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'floor_plan'       => 'nullable|mimes:pdf|max:10240',
            'features'         => 'nullable|mimes:pdf|max:10240',
            'amenity_ids'      => 'nullable|array',
            'amenity_ids.*'    => 'exists:amenities,id',
            'current_images'   => 'nullable|array',
            'current_images.*' => 'image|mimes:jpeg,png,jpg,webp|max:4096',
            'promo_images'     => 'nullable|array',
            'promo_images.*'   => 'image|mimes:jpeg,png,jpg,webp|max:4096',
            'building_height'  => 'nullable|string|max:100',
            'number_of_units'  => 'nullable|string|max:100',
            'unit_per_floor'   => 'nullable|string|max:100',
            'bedroom_option'   => 'nullable|string|max:100',
        ]);

        // Create project first to get ID
        $project = Project::create([
            'title'       => $request->title,
            'status'      => $request->status,
            'type'        => $request->type,
            'location'    => $request->location,
            'address'     => $request->address,
            'land_area'   => $request->land_area,

            // ✅ NEW
            'building_height' => $request->building_height,
            'number_of_units' => $request->number_of_units,
            'unit_per_floor'  => $request->unit_per_floor,
            'bedroom_option'  => $request->bedroom_option,

            'elevator'    => $request->elevator,
            'stair'       => $request->stair,
            'consultant'  => $request->consultant,
            'video'       => $request->video,
            'details'     => $request->details,
            'is_featured' => $request->boolean('is_featured'),
            'meta_title'  => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords'    => $request->meta_keywords,
        ]);

        $this->createProjectFolders($project->id);
        $base    = "project/images/{$project->id}";
        $updates = [];

        // Hero & Featured
        if ($request->hasFile('hero_image')) {
            $updates['hero_image'] = $this->storePublicFile($request->file('hero_image'), "{$base}/current");
        }
        if ($request->hasFile('featured_image')) {
            $updates['featured_image'] = $this->storePublicFile($request->file('featured_image'), "{$base}/current");
        }

        // PDFs
        if ($request->hasFile('floor_plan')) {
            $updates['floor_plan'] = $this->storePublicFile($request->file('floor_plan'), "{$base}/downloads");
        }
        if ($request->hasFile('features')) {
            $updates['features'] = $this->storePublicFile($request->file('features'), "{$base}/downloads");
        }

        if (!empty($updates)) {
            $project->update($updates);
        }

        // Current Images
        $this->storeProjectImages($request, $project, 'current_images', 'current');

        // Promo Images
        $this->storeProjectImages($request, $project, 'promo_images', 'promo');

        // Amenities
        $this->syncAmenities($request, $project);

        // Sync Dynamic Features
        $this->syncSpecifications($request, $project);
        $this->syncApprovals($request, $project);
        $this->syncNearbyPlaces($request, $project);
        $this->syncProgressUpdates($request, $project);

        return redirect()->route('projects.index')
            ->with('success', 'Project created successfully!');
    }

    public function edit(Project $project)
    {
        $amenityTemplates = Amenity::orderBy('title')->get();
        $project->load(['amenities', 'currentImages', 'promoImages']);
        return view('admin.projects.edit', compact('project', 'amenityTemplates'));
    }

    public function update(Request $request, Project $project)
{
    $request->validate([
        'title'                    => 'required|string|max:255',
        'status'                   => 'required|in:upcoming,ongoing,completed',
        'type'                     => 'nullable|string|max:100',
        'location'                 => 'nullable|string|max:255',
        'address'                  => 'nullable|string|max:500',
        'land_area'                => 'nullable|string|max:100',
        'elevator'                 => 'nullable|string|max:100',
        'stair'                    => 'nullable|string|max:100',
        'consultant'               => 'nullable|string|max:255',
        'video'                    => 'nullable|string|max:500',
        'details'                  => 'nullable|string',
        'is_featured'              => 'nullable|boolean',
        'meta_title'               => 'nullable|string|max:255',
        'meta_description'         => 'nullable|string',
        'meta_keywords'            => 'nullable|string',
        'hero_image'               => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        'featured_image'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        'floor_plan'               => 'nullable|mimes:pdf|max:10240',
        'features'                 => 'nullable|mimes:pdf|max:10240',
        'amenity_ids'              => 'nullable|array',
        'amenity_ids.*'            => 'exists:amenities,id',
        'current_images'           => 'nullable|array',
        'current_images.*'         => 'image|mimes:jpeg,png,jpg,webp|max:4096',
        'promo_images'             => 'nullable|array',
        'promo_images.*'           => 'image|mimes:jpeg,png,jpg,webp|max:4096',
        // ✅ FIXED: field names match what blade sends
        'delete_current_images'    => 'nullable|array',
        'delete_current_images.*'  => 'exists:project_images,id',
        'delete_promo_images'      => 'nullable|array',
        'delete_promo_images.*'    => 'exists:project_images,id',
        'building_height'          => 'nullable|string|max:100',
        'number_of_units'          => 'nullable|string|max:100',
        'unit_per_floor'           => 'nullable|string|max:100',
        'bedroom_option'           => 'nullable|string|max:100',
    ]);

    $base    = "project/images/{$project->id}";
    $updates = [
        'title'          => $request->title,
        'status'         => $request->status,
        'type'           => $request->type,
        'location'       => $request->location,
        'address'        => $request->address,
        'land_area'      => $request->land_area,
        'building_height'=> $request->building_height,
        'number_of_units'=> $request->number_of_units,
        'unit_per_floor' => $request->unit_per_floor,
        'bedroom_option' => $request->bedroom_option,
        'elevator'       => $request->elevator,
        'stair'          => $request->stair,
        'consultant'     => $request->consultant,
        'video'          => $request->video,
        'details'        => $request->details,
        'is_featured'    => $request->boolean('is_featured'),
        'meta_title'     => $request->meta_title,
        'meta_description' => $request->meta_description,
        'meta_keywords'    => $request->meta_keywords,
    ];

    if ($request->hasFile('hero_image')) {
        $this->deletePublicFile($project->hero_image);
        $updates['hero_image'] = $this->storePublicFile($request->file('hero_image'), "{$base}/current");
    }
    if ($request->hasFile('featured_image')) {
        $this->deletePublicFile($project->featured_image);
        $updates['featured_image'] = $this->storePublicFile($request->file('featured_image'), "{$base}/current");
    }
    if ($request->hasFile('floor_plan')) {
        $this->deletePublicFile($project->floor_plan);
        $updates['floor_plan'] = $this->storePublicFile($request->file('floor_plan'), "{$base}/downloads");
    }
    if ($request->hasFile('features')) {
        $this->deletePublicFile($project->features);
        $updates['features'] = $this->storePublicFile($request->file('features'), "{$base}/downloads");
    }

    $project->update($updates);

    // ✅ FIXED: correct input names matching blade's data-field attributes
    $this->deleteProjectImages($request->input('delete_current_images', []), $project);
    $this->deleteProjectImages($request->input('delete_promo_images', []), $project);

    // Add new images
    $this->storeProjectImages($request, $project, 'current_images', 'current');
    $this->storeProjectImages($request, $project, 'promo_images', 'promo');

    // Sync amenities
    $this->syncAmenities($request, $project);

    // Sync Dynamic Features
    $this->syncSpecifications($request, $project);
    $this->syncApprovals($request, $project);
    $this->syncNearbyPlaces($request, $project);
    $this->syncProgressUpdates($request, $project);

    return redirect()->route('projects.index')
        ->with('success', 'Project updated successfully!');
}

    public function destroy(Project $project)
    {
        // Delete entire project folder (all images inside)
        $folder = public_path("project/images/{$project->id}");
        if (File::exists($folder)) {
            File::deleteDirectory($folder);
        }

        $project->delete(); // cascades: project_images, project_amenity

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully!');
    }

    // ══════════════════════════════════════════════════════
    //  PROJECT IMAGES
    // ══════════════════════════════════════════════════════

    /**
     * Store multiple uploaded images into project_images table.
     * $inputName : request key  (e.g. 'current_images')
     * $type      : 'current' | 'promo'
     */
    private function storeProjectImages(Request $request, Project $project, string $inputName, string $type): void
    {
        if (!$request->hasFile($inputName)) return;

        $base     = "project/images/{$project->id}/{$type}";
        $position = $project->projectImages()->where('type', $type)->max('position') ?? -1;

        foreach ($request->file($inputName) as $file) {
            $path = $this->storePublicFile($file, $base);
            $project->projectImages()->create([
                'path'     => $path,
                'type'     => $type,
                'position' => ++$position,
            ]);
        }
    }

    /**
     * Delete specific project images by their IDs.
     */
    private function deleteProjectImages(array $ids, Project $project): void
    {
        if (empty($ids)) return;

        $images = $project->projectImages()->whereIn('id', $ids)->get();
        foreach ($images as $image) {
            $this->deletePublicFile($image->path);
            $image->delete();
        }
    }

    // ══════════════════════════════════════════════════════
    //  AMENITY SYNC
    // ══════════════════════════════════════════════════════

    private function syncAmenities(Request $request, Project $project): void
    {
        $amenityIds = $request->input('amenity_ids', []);
        $syncData   = [];
        foreach ($amenityIds as $position => $amenityId) {
            $syncData[$amenityId] = ['position' => $position];
        }
        $project->amenities()->sync($syncData);
    }

    // ══════════════════════════════════════════════════════
    //  DYNAMIC FEATURES SYNC
    // ══════════════════════════════════════════════════════

    private function syncSpecifications(Request $request, Project $project): void
    {
        $project->specifications()->delete();
        if ($request->has('specifications')) {
            foreach ($request->specifications as $index => $spec) {
                if (!empty($spec['name'])) {
                    $project->specifications()->create([
                        'name' => $spec['name'],
                        'value' => $spec['value'] ?? '',
                        'sort_order' => $index
                    ]);
                }
            }
        }
    }

    private function syncNearbyPlaces(Request $request, Project $project): void
    {
        $project->nearbyPlaces()->delete();
        if ($request->has('nearby_places')) {
            foreach ($request->nearby_places as $index => $place) {
                if (!empty($place['name'])) {
                    $project->nearbyPlaces()->create([
                        'type' => $place['type'] ?? '',
                        'name' => $place['name'],
                        'distance' => $place['distance'] ?? '',
                        'sort_order' => $index
                    ]);
                }
            }
        }
    }

    private function syncApprovals(Request $request, Project $project): void
    {
        $submittedApprovals = $request->input('approvals', []);
        $submittedFiles = $request->file('approvals', []);
        
        $keptLogos = [];
        foreach ($submittedApprovals as $index => $appData) {
             if (isset($appData['existing_logo'])) {
                 $keptLogos[] = $appData['existing_logo'];
             }
        }
        
        foreach ($project->approvals as $oldApp) {
            if ($oldApp->logo && !in_array($oldApp->logo, $keptLogos)) {
                $this->deletePublicFile($oldApp->logo);
            }
        }
        
        $project->approvals()->delete();
        
        foreach ($submittedApprovals as $index => $appData) {
            if (!empty($appData['name'])) {
                $logoPath = $appData['existing_logo'] ?? null;
                
                if (isset($submittedFiles[$index]['logo'])) {
                    if ($logoPath) {
                        $this->deletePublicFile($logoPath);
                    }
                    $logoPath = $this->storePublicFile($submittedFiles[$index]['logo'], "project/images/{$project->id}/approvals");
                }
                
                $project->approvals()->create([
                    'name' => $appData['name'],
                    'logo' => $logoPath,
                    'sort_order' => $index
                ]);
            }
        }
    }

    private function syncProgressUpdates(Request $request, Project $project): void
    {
        $submittedProgress = $request->input('progress_updates', []);
        $submittedFiles = $request->file('progress_updates', []);
        
        $keptImages = [];
        foreach ($submittedProgress as $index => $progData) {
             if (isset($progData['existing_image'])) {
                 $keptImages[] = $progData['existing_image'];
             }
        }
        
        foreach ($project->progressUpdates as $oldProg) {
            if ($oldProg->image && !in_array($oldProg->image, $keptImages)) {
                $this->deletePublicFile($oldProg->image);
            }
        }
        
        $project->progressUpdates()->delete();
        
        foreach ($submittedProgress as $index => $progData) {
            if (!empty($progData['title']) && !empty($progData['date'])) {
                $imgPath = $progData['existing_image'] ?? null;
                
                if (isset($submittedFiles[$index]['image'])) {
                    if ($imgPath) {
                        $this->deletePublicFile($imgPath);
                    }
                    $imgPath = $this->storePublicFile($submittedFiles[$index]['image'], "project/images/{$project->id}/progress");
                }
                
                $project->progressUpdates()->create([
                    'title' => $progData['title'],
                    'date' => $progData['date'],
                    'description' => $progData['description'] ?? null,
                    'image' => $imgPath,
                    'sort_order' => $index
                ]);
            }
        }
    }

    // ══════════════════════════════════════════════════════
    //  AMENITY TEMPLATE CRUD
    // ══════════════════════════════════════════════════════

    public function storeAmenityTemplate(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:amenities,title',
            'icon'  => 'nullable|image|mimes:png|max:512',
        ]);

        $data = ['title' => $request->title, 'position' => 0];

        if ($request->hasFile('icon')) {
            $data['icon'] = $this->storePublicFile($request->file('icon'), 'project/amenity-icons');
        }

        Amenity::create($data);

        return redirect()->back()->with('success', 'Amenity template added!');
    }

    public function updateAmenityTemplate(Request $request, Amenity $amenity)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:amenities,title,' . $amenity->id,
            'icon'  => 'nullable|image|mimes:png|max:512',
        ]);

        $data = ['title' => $request->title];

        if ($request->hasFile('icon')) {
            $this->deletePublicFile($amenity->icon);
            $data['icon'] = $this->storePublicFile($request->file('icon'), 'project/amenity-icons');
        }

        $amenity->update($data);

        return redirect()->back()->with('success', 'Amenity template updated!');
    }

    public function destroyAmenityTemplate(Amenity $amenity)
    {
        $this->deletePublicFile($amenity->icon);
        $amenity->delete();

        return redirect()->back()->with('success', 'Amenity template deleted!');
    }
}
