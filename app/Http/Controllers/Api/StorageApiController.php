<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class StorageApiController extends Controller
{
    public function __construct(private readonly StorageService $storage)
    {
    }

    /**
     * Melihat seluruh file yang tersimpan pada Laravel Storage disk `public`.
     */
    public function index(Request $request): JsonResponse
    {
        $folder = trim((string) $request->query('folder', ''));
        if ($folder !== '' && !in_array($folder, StorageService::ALLOWED_FOLDERS, true)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Folder storage tidak valid.',
            ], 422);
        }

        return response()->json([
            'status' => 'success',
            'disk'   => StorageService::DISK,
            'data'   => $this->storage->listFiles($folder),
        ]);
    }

    /**
     * Endpoint File Upload API (`multipart/form-data`) terproteksi JWT.
     */
    public function upload(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'file'   => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
            'folder' => ['nullable', 'string', Rule::in(StorageService::ALLOWED_FOLDERS)],
        ], [
            'file.required' => 'Field file wajib dikirim (multipart/form-data).',
            'file.mimes'    => 'Format file diizinkan hanya JPG, PNG, WEBP, atau PDF.',
            'file.max'      => 'Ukuran file maksimal 2 MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi file upload gagal.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $folder = (string) ($request->input('folder') ?: 'attachments');
        $file = $request->file('file');
        $path = $this->storage->storeUploadedFile($file, $folder);

        return response()->json([
            'status'  => 'success',
            'message' => 'File berhasil diunggah dan disimpan ke Laravel Storage.',
            'data'    => [
                'disk'          => StorageService::DISK,
                'folder'        => $folder,
                'path'          => $path,
                'url'           => $this->storage->url($path),
                'original_name' => $file->getClientOriginalName(),
                'mime_type'     => $file->getClientMimeType(),
                'size_bytes'    => $file->getSize(),
            ],
        ], 201);
    }

    /**
     * Menghapus file dari Laravel Storage disk `public`.
     */
    public function destroy(Request $request): JsonResponse
    {
        $path = trim((string) $request->input('path', ''));
        if ($path === '' || str_contains($path, '..')) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Path file tidak valid.',
            ], 422);
        }

        if (!$this->storage->exists($path)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'File tidak ditemukan di storage.',
            ], 404);
        }

        $this->storage->delete($path);

        return response()->json([
            'status'  => 'success',
            'message' => 'File berhasil dihapus dari Laravel Storage.',
        ]);
    }
}
