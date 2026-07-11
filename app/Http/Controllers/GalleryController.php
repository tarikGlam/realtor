<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GalleryController extends Controller
{
    // ── Index ──────────────────────────────────────────────────
    public function index(): View
    {
        $images     = GalleryImage::ordered()->paginate(12);
        $categories = GalleryImage::getAllCategories();

        return view('admin.gallery.index', compact('images', 'categories'));
    }

    // ── Store ──────────────────────────────────────────────────
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'images'           => 'required|array|min:1',
            'images.*'         => 'required|image|mimes:jpeg,png,gif,webp|max:4096',
            'title'            => 'nullable|string|max:255',
            'description'      => 'nullable|string',
            'category'         => 'nullable|string|max:100',
            'is_active'        => 'nullable|boolean',
        ]);

        $sortStart = GalleryImage::max('sort_order') + 1;

        foreach ($request->file('images') as $index => $file) {
            $filename    = time() . '_' . uniqid() . '_' . $index . '.' . $file->getClientOriginalExtension();
            $destination = public_path('gallery');

            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            $file->move($destination, $filename);

            GalleryImage::create([
                'title'       => $request->title,
                'description' => $request->description,
                'image'       => 'gallery/' . $filename,
                'category'    => $request->category,
                'sort_order'  => $sortStart + $index,
                'is_active'   => $request->boolean('is_active', true),
            ]);
        }

        $count = count($request->file('images'));
        return redirect()->route('gallery.index')
                         ->with('success', "{$count} image(s) uploaded successfully!");
    }

    // ── Update ─────────────────────────────────────────────────
    public function update(Request $request, GalleryImage $gallery): RedirectResponse
    {
        $request->validate([
            'image'       => 'nullable|image|mimes:jpeg,png,gif,webp|max:4096',
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'nullable|string|max:100',
            'sort_order'  => 'nullable|integer|min:0',
            'is_active'   => 'nullable|boolean',
        ]);

        $data = [
            'title'       => $request->title,
            'description' => $request->description,
            'category'    => $request->category,
            'sort_order'  => $request->sort_order ?? $gallery->sort_order,
            'is_active'   => $request->boolean('is_active'),
        ];

        // নতুন image এলে পুরনোটা মুছো
        if ($request->hasFile('image')) {
            if ($gallery->image && file_exists(public_path($gallery->image))) {
                @unlink(public_path($gallery->image));
            }

            $file        = $request->file('image');
            $filename    = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('gallery');

            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            $file->move($destination, $filename);
            $data['image'] = 'gallery/' . $filename;
        }

        $gallery->update($data);

        return redirect()->route('gallery.index')
                         ->with('success', 'Image updated successfully!');
    }

    // ── Destroy ────────────────────────────────────────────────
    public function destroy(GalleryImage $gallery): RedirectResponse
    {
        $gallery->delete(); // Model booted() দিয়ে file auto-delete

        return redirect()->route('gallery.index')
                         ->with('success', 'Image deleted successfully!');
    }

    // ── Toggle active ──────────────────────────────────────────
    public function toggle(GalleryImage $gallery): RedirectResponse
    {
        $gallery->update(['is_active' => !$gallery->is_active]);

        $msg = $gallery->is_active ? 'Image activated!' : 'Image deactivated!';
        return redirect()->route('gallery.index')->with('success', $msg);
    }

    // ── Bulk delete ────────────────────────────────────────────
    public function bulkDelete(Request $request): RedirectResponse
    { 
        $request->validate([
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:gallery_images,id',
        ]);

        $images = GalleryImage::whereIn('id', $request->ids)->get();
        foreach ($images as $image) {
            $image->delete();
        }

        return redirect()->route('gallery.index')
                         ->with('success', count($request->ids) . ' image(s) deleted!');
    }

    // ── Reorder (sort_order update via AJAX) ───────────────────
    public function reorder(Request $request)
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'integer|exists:gallery_images,id',
        ]);

        foreach ($request->order as $index => $id) {
            GalleryImage::where('id', $id)->update(['sort_order' => $index + 1]);
        }

        return response()->json(['success' => true, 'message' => 'Order updated!']);
    }

    // ── Frontend: active images ────────────────────────────────
    public function getActive()
    {
        return GalleryImage::getActive();
    }
}
