<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PressMedia;
use App\Models\PressMediaCategory;
use Illuminate\Http\Request;

class PressMediaController extends Controller
{
    // ══════════════════════════════════════════
    //  PRESS MEDIA CRUD
    // ══════════════════════════════════════════

    public function index()
    {
        $pressMedias = PressMedia::with('category')->latest()->paginate(12);
        $categories  = PressMediaCategory::latest()->get();

        return view('admin.press-media.index', compact('pressMedias', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:press_media_categories,id',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'link'        => 'nullable|url|max:500',   // ← এটা যোগ করুন
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadFile($request, 'images/press-media', 'image');
        }

        PressMedia::create($validated);

        return redirect()->route('press-media.index')
            ->with('success', 'Press media created successfully!');
    }

    public function create()
    {
        $categories = PressMediaCategory::latest()->get();
        return view('admin.press-media.create', compact('categories'));
    }

    public function edit(PressMedia $pressMedia)
    {
        $categories = PressMediaCategory::latest()->get();
        return view('admin.press-media.edit', compact('pressMedia', 'categories'));
    }

    public function update(Request $request, PressMedia $pressMedia)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:press_media_categories,id',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'link'       => 'nullable|string',
        ]);
        if ($request->hasFile('image')) {
            $this->deleteFile($pressMedia->image);
            $validated['image'] = $this->uploadFile($request, 'images/press-media', 'image');
        } else {
            unset($validated['image']);
        }
        $pressMedia->update($validated);

        return redirect()->route('press-media.index')
            ->with('success', 'Press media updated successfully!');
    }

    public function destroy(PressMedia $pressMedia)
    {
        $this->deleteFile($pressMedia->image);
        $pressMedia->delete();

        return redirect()->route('press-media.index')
            ->with('success', 'Press media deleted successfully!');
    }

    // ══════════════════════════════════════════
    //  PRESS MEDIA CATEGORY CRUD
    // ══════════════════════════════════════════

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:press_media_categories,name',
        ]);

        PressMediaCategory::create(['name' => $request->name]);

        return redirect()->route('press-media.index')
            ->with('success', 'Category created successfully!');
    }

    public function updateCategory(Request $request, PressMediaCategory $pressMediaCategory)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:press_media_categories,name,' . $pressMediaCategory->id,
        ]);

        $pressMediaCategory->update(['name' => $request->name]);

        return redirect()->route('press-media.index')
            ->with('success', 'Category updated successfully!');
    }

    public function destroyCategory(PressMediaCategory $pressMediaCategory)
    {
        if ($pressMediaCategory->pressMedia()->count() > 0) {
            return redirect()->route('press-media.index')
                ->with('error', 'Cannot delete category with existing press media!');
        }

        $pressMediaCategory->delete();

        return redirect()->route('press-media.index')
            ->with('success', 'Category deleted successfully!');
    }
}
