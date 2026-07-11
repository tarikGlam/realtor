<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SliderController extends Controller
{
    /**
     * সব slider দেখাও — নতুন থেকে পুরনো
     */
    public function index(): View
    {
        $sliders = Slider::latest()->paginate(9);

        return view('admin.slider.index', compact('sliders'));
    }

    /**
     * Create ফর্ম দেখাও
     */
    public function create(): View
    {
        return view('admin.slider.create');
    }

    /**
     * নতুন slider সেভ করো
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'image'     => 'required|image|mimes:jpeg,png,gif,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $imagePath = $this->uploadImage($request);

        Slider::create([
            'image'     => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('sliders.index')
                         ->with('success', 'Slider created successfully!');
    }

    /**
     * Edit ফর্ম দেখাও
     */
    public function edit(Slider $slider): View
    {
        return view('admin.slider.edit', compact('slider'));
    }

    /**
     * Slider আপডেট করো
     */
    public function update(Request $request, Slider $slider): RedirectResponse
    {
        $request->validate([
            'image'     => 'nullable|image|mimes:jpeg,png,gif,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        $data = [
            'is_active' => $request->boolean('is_active'),
        ];

        // নতুন image আপলোড হলে পুরনোটা মুছে নতুনটা রাখো
        if ($request->hasFile('image')) {
            $this->deleteImageFile($slider->image);
            $data['image'] = $this->uploadImage($request);
        }

        $slider->update($data);

        return redirect()->route('sliders.index')
                         ->with('success', 'Slider updated successfully!');
    }

    /**
     * Slider মুছো (image সহ)
     */
    public function destroy(Slider $slider): RedirectResponse
    {
        $slider->delete(); // Model::booted() দিয়ে image auto-delete হবে

        return redirect()->route('sliders.index')
                         ->with('success', 'Slider deleted successfully!');
    }

    /**
     * Active/Inactive toggle করো
     */
    public function toggle(Slider $slider): RedirectResponse
    {
        $slider->update(['is_active' => !$slider->is_active]);

        $message = $slider->is_active
            ? 'Slider activated successfully!'
            : 'Slider deactivated successfully!';

        return redirect()->route('sliders.index')
                         ->with('success', $message);
    }

    /**
     * Frontend এর জন্য active sliders
     */
    public function getActive()
    {
        return Slider::getActive();
    }

    // ─── Private Helpers ──────────────────────────────────────────

    /**
     * Image আপলোড করে path রিটার্ন করো
     */
    private function uploadImage(Request $request): string
    {
        $file        = $request->file('image');
        $filename    = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $destination = public_path('sliders');

        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $file->move($destination, $filename);

        return 'sliders/' . $filename;
    }

    /**
     * public/ ফোল্ডার থেকে image ফাইল মুছো
     */
    private function deleteImageFile(?string $imagePath): void
    {
        if ($imagePath && file_exists(public_path($imagePath))) {
            @unlink(public_path($imagePath));
        }
    }
}
