<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FilePreview
{
    public const UPLOAD_TYPES = 'pdf,docx,pptx,jpg,jpeg,png,webp,mp3,mp4,txt,csv';

    public static function kind(?string $path): ?string
    {
        return match (strtolower(pathinfo($path ?? '', PATHINFO_EXTENSION))) {
            'pdf' => 'pdf', 'docx' => 'docx', 'pptx' => 'pptx',
            'jpg', 'jpeg', 'png', 'webp' => 'image',
            'mp3' => 'audio', 'mp4' => 'video', 'txt', 'csv' => 'text',
            default => null,
        };
    }

    public static function response(string $path): BinaryFileResponse
    {
        abort_unless(self::kind($path), 415);
        abort_unless(Storage::disk('local')->exists($path), 404);
        $mime = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'pdf' => 'application/pdf', 'jpg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp',
            'mp3' => 'audio/mpeg', 'mp4' => 'video/mp4',
            // Office and text are fetched by the local viewer, never executed as a document.
            default => 'application/octet-stream',
        };
        return response()->file(Storage::disk('local')->path($path), [
            'Content-Type' => $mime,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; frame-ancestors 'self'",
        ]);
    }
}
