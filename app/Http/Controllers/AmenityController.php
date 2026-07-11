<?php

namespace App\Http\Controllers;

use App\Models\Amenity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AmenityController extends Controller
{
    public function index()
    {
        $amenities = Amenity::withCount('projects')->latest()->paginate(15);
        return view('admin.amenities.index', compact('amenities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:amenities,title',
            'description' => 'nullable|string|max:500',
            'icon'  => 'nullable|image|mimes:png|max:512',
        ]);

        $data = ['title' => $request->title, 'description' => $request->description, 'position' => 0];

        if ($request->hasFile('icon')) {
            $data['icon'] = $this->storePublicFile($request->file('icon'), 'project/amenity-icons');
        }

        Amenity::create($data);

        return redirect()->route('amenities.index')
            ->with('success', 'Amenity created successfully!');
    }

    public function edit(Amenity $amenity)
    {
        return view('admin.amenities.edit', compact('amenity'));
    }

    public function update(Request $request, Amenity $amenity)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:amenities,title,' . $amenity->id,
            'description' => 'nullable|string|max:500',
            'icon'  => 'nullable|image',
        ]);

        $data = ['title' => $request->title, 'description' => $request->description];
        if ($request->hasFile('icon')) {
            $this->deletePublicFile($amenity->icon);
            $data['icon'] = $this->storePublicFile($request->file('icon'), 'project/amenity-icons');
        }

        $amenity->update($data);
        return redirect()->route('amenities.index')
            ->with('success', 'Amenity updated successfully!');
    }

    public function destroy(Amenity $amenity)
    {
        $this->deletePublicFile($amenity->icon);
        $amenity->delete();

        return redirect()->route('amenities.index')
            ->with('success', 'Amenity deleted successfully!');
    }

    // ── Helpers ──────────────────────────────────────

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
}
