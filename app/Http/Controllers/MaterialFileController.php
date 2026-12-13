<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MaterialFileController extends Controller
{
    public function view(Material $material): StreamedResponse
    {
        $this->authorizeAccess($material);

        $ext = strtolower(pathinfo($material->file_path, PATHINFO_EXTENSION));
        $filename = $this->buildFilename($material, $ext);

        $headers = [];
        if (in_array($ext, ['txt', 'csv', 'md'], true)) {
            $headers['Content-Type'] = 'text/plain; charset=UTF-8';
        } elseif (in_array($ext, ['html', 'htm', 'svg'], true)) {
            $headers['Content-Security-Policy'] = "default-src 'none'; img-src 'self' data:; style-src 'unsafe-inline'";
        }

        return Storage::disk('public')->response($material->file_path, $filename, $headers);
    }

    public function download(Material $material): StreamedResponse
    {
        $this->authorizeAccess($material);

        $ext = strtolower(pathinfo($material->file_path, PATHINFO_EXTENSION));
        $filename = $this->buildFilename($material, $ext);

        return Storage::disk('public')->download($material->file_path, $filename);
    }

    private function authorizeAccess(Material $material): void
    {
        $user = Auth::user();

        if (! $user->isAdmin() && $material->status !== 'approved' && $material->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke materi ini.');
        }

        if (! $material->file_path || ! Storage::disk('public')->exists($material->file_path)) {
            abort(404, 'File materi tidak ditemukan.');
        }
    }

    private function buildFilename(Material $material, string $ext): string
    {
        $base = Str::slug($material->title) ?: 'materi-' . $material->id;

        return $ext !== '' ? "{$base}.{$ext}" : $base;
    }
}
