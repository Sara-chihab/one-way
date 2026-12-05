<?php

namespace App\Domain\Identity\Services;

use App\Models\Document;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentStorage
{
    private const DISK = 'documents';

    public function store(UploadedFile $file, string $ownerType, int $ownerId, string $type): Document
    {
        $path = sprintf('%s/%d/%s/%s.bin', class_basename($ownerType), $ownerId, $type, Str::uuid());

        Storage::disk(self::DISK)->put($path, Crypt::encryptString($file->get()));

        return Document::create([
            'owner_type' => $ownerType,
            'owner_id'   => $ownerId,
            'type'       => $type,
            'mime'       => $file->getMimeType(),
            'disk_path'  => $path,
        ]);
    }

    public function read(Document $document): string
    {
        return Crypt::decryptString(Storage::disk(self::DISK)->get($document->disk_path));
    }
}
