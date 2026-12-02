<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageUploadService
{
    public function upload(UploadedFile $file, string $folder = 'general'): string
    {
        $cleanFolder = preg_replace('/[^a-zA-Z0-9_-]/', '', $folder) ?: 'general';
        $directory = public_path('uploads/'.$cleanFolder);

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = now()->format('YmdHis').'_'.Str::random(8).'.'.$extension;
        $file->move($directory, $filename);

        return 'uploads/'.$cleanFolder.'/'.$filename;
    }
}
