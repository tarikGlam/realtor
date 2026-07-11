<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::latest();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('original_name', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%");
        }

        if ($request->has('folder') && $request->folder != '') {
            $query->where('folder', $request->folder);
        }

        $media = $query->paginate(24);
        $folders = Media::select('folder')->distinct()->whereNotNull('folder')->pluck('folder');

        if ($request->ajax()) {
            return response()->json([
                'html' => view('admin.media.partials.grid', compact('media'))->render(),
                'pagination' => (string) $media->links()
            ]);
        }

        return view('admin.media.index', compact('media', 'folders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,gif,svg,webp,pdf,mp4,webm|max:10240', // 10MB
            'folder' => 'nullable|string'
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $safeName = \Illuminate\Support\Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $mimeType = $file->getMimeType();
        $size = $file->getSize();
        
        $folder = $request->folder ?? 'general';
        $path = $file->storeAs("media/{$folder}", time() . '_' . $safeName, 'public');

        $dimensions = null;
        if (str_starts_with($mimeType, 'image/')) {
            $dimensions = @getimagesize($file->getPathname());
        }

        $media = Media::create([
            'disk' => 'public',
            'path' => $path,
            'file_name' => basename($path),
            'original_name' => $originalName,
            'mime_type' => $mimeType,
            'size' => $size,
            'width' => $dimensions ? $dimensions[0] : null,
            'height' => $dimensions ? $dimensions[1] : null,
            'folder' => $folder,
            'title' => pathinfo($originalName, PATHINFO_FILENAME),
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'media' => $media]);
        }

        return redirect()->route('admin.media.index')->with('success', 'File uploaded successfully.');
    }

    public function update(Request $request, Media $medium)
    {
        $request->validate([
            'alt_text' => 'nullable|string',
            'title' => 'nullable|string',
            'caption' => 'nullable|string',
        ]);

        $medium->update($request->only('alt_text', 'title', 'caption'));

        if ($request->ajax()) {
            return response()->json(['success' => true, 'media' => $medium]);
        }

        return redirect()->back()->with('success', 'Media updated successfully.');
    }

    public function destroy(Media $medium)
    {
        // 1. Check if media is in use
        $inUse = false;

        // Check Projects
        if (\App\Models\Project::where('featured_image', $medium->id)->exists()) {
            $inUse = true;
        }

        // Check Blocks (JSON)
        if (!$inUse && \App\Models\ContentBlock::where('content', 'LIKE', '%"image_id":'.$medium->id.'%')
            ->orWhere('content', 'LIKE', '%"image_id": '.$medium->id.'%')->exists()) {
            $inUse = true;
        }

        if ($inUse) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'This media is currently in use and cannot be deleted.'], 403);
            }
            return redirect()->back()->with('error', 'This media is currently in use and cannot be deleted.');
        }

        // Delete file from storage
        if (Storage::disk($medium->disk)->exists($medium->path)) {
            Storage::disk($medium->disk)->delete($medium->path);
        }

        $medium->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('admin.media.index')->with('success', 'Media deleted successfully.');
    }
}
