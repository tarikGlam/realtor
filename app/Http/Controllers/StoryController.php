<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Story;
use App\Models\StoryCategory;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    // ══════════════════════════════════════════
    //  STORY CRUD
    // ══════════════════════════════════════════

    public function index()
    {
        $stories    = Story::with('category')->latest()->paginate(12);
        $categories = StoryCategory::latest()->get();

        return view('admin.stories.index', compact('stories', 'categories'));
    }

    public function create()
    {
        $categories = StoryCategory::latest()->get();
        return view('admin.stories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'required|string',
            'category_id'      => 'required|exists:story_categories,id',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords'    => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadFile($request, 'images/story', 'image');
        }

        Story::create($validated);

        return redirect()->route('stories.index')
            ->with('success', 'Story created successfully!');
    }

    public function edit(Story $story)
    {
        $categories = StoryCategory::latest()->get();
        return view('admin.stories.edit', compact('story', 'categories'));
    }

    public function update(Request $request, Story $story)
    {
        $validated = $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'required|string',
            'category_id'      => 'required|exists:story_categories,id',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords'    => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            $this->deleteFile($story->image);
            $validated['image'] = $this->uploadFile($request, 'images/story', 'image');
        } else {
            unset($validated['image']);
        }

        $story->update($validated);
        
        return redirect()->route('stories.index')
            ->with('success', 'Story updated successfully!');
    }

    public function destroy(Story $story)
    {
        $this->deleteFile($story->image);
        $story->delete();

        return redirect()->route('stories.index')
            ->with('success', 'Story deleted successfully!');
    }

    // ══════════════════════════════════════════
    //  STORY CATEGORY CRUD
    // ══════════════════════════════════════════

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:story_categories,name',
        ]);

        StoryCategory::create(['name' => $request->name]);

        return redirect()->route('stories.index')
            ->with('success', 'Category created successfully!');
    }

    public function updateCategory(Request $request, StoryCategory $storyCategory)
{
    $request->validate([
        'name' => 'required|string|max:255|unique:story_categories,name,' . $storyCategory->id,
    ]);

    $storyCategory->update(['name' => $request->name]);

    // ✅ AJAX request হলে JSON return, নইলে redirect
    if ($request->ajax() || $request->wantsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully!',
        ]);
    }

    return redirect()->route('stories.index')
        ->with('success', 'Category updated successfully!');
}

    public function destroyCategory(StoryCategory $storyCategory)
    {
        if ($storyCategory->stories()->count() > 0) {
            return redirect()->route('stories.index')
                ->with('error', 'Cannot delete category with existing stories!');
        }

        $storyCategory->delete();

        return redirect()->route('stories.index')
            ->with('success', 'Category deleted successfully!');
    }
}
