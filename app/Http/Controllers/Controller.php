<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function uploadFile($request, string $folder = 'images', string $inputName = 'image'): string
    {
        $file          = $request->file($inputName);
        $originalName  = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension     = $file->getClientOriginalExtension();
        $dateTime      = now()->format('d-m-Y_H-i-s');
        $filename      = $originalName . '_' . $dateTime . '.' . $extension;
        $destination   = public_path($folder);

        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $file->move($destination, $filename);

        return $folder . '/' . $filename;
    }

    protected function deleteFile(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            unlink(public_path($path));
        }
    }
}
