<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class SupabaseStorageService
{
    public function upload(UploadedFile $file, string $folder): string
    {
        $extension = $file->guessExtension() ?? 'jpg';

        $fileName = Str::uuid() . '.' . $extension;

        $path = trim($folder, '/') . '/' . $fileName;

        $url = rtrim(config('services.supabase.url'), '/')
            . '/storage/v1/object/photo/' . $path;

        $response = Http::withHeaders([
            'apikey' => config('services.supabase.secret_key'),
            'Content-Type' => $file->getMimeType(),
            'x-upsert' => 'false',
        ])->withBody(
            file_get_contents($file->getRealPath()),
            $file->getMimeType()
        )->post($url);

        $response->throw();

        return $path;
    }

    public function createSignedUrl(string $path, int $expiresIn = 3600): string
    {
        $url = rtrim(config('services.supabase.url'), '/')
            . '/storage/v1/object/sign/photo/' . $path;

        $response = Http::withHeaders([
            'apikey' => config('services.supabase.secret_key'),
        ])->post($url, [
            'expiresIn' => $expiresIn,
        ]);

        $response->throw();

        $signedUrl = $response->json('signedURL');

        if (!$signedUrl) {
            throw new \RuntimeException('Supabase tidak mengembalikan Signed URL.');
        }

        if (str_starts_with($signedUrl, 'http')) {
            return $signedUrl;
        }

        return rtrim(config('services.supabase.url'), '/')
            . '/storage/v1/'
            . ltrim($signedUrl, '/');
    }

}
