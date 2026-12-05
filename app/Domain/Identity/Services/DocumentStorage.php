<?php

namespace App\Domain\Identity\Services;

use App\Models\IdentityDocument;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentStorage
{
    private const DISK = 'documents';

    /** Stocke le fichier chiffré sur le disque privé et crée l'enregistrement. */
    public function store(UploadedFile $file, int $userId, string $type, ?int $carId = null): IdentityDocument
    {
        $path = sprintf('users/%d/%s/%s.bin', $userId, $type, Str::uuid());

        Storage::disk(self::DISK)->put($path, Crypt::encryptString($file->get()));

        return IdentityDocument::create([
            'user_id'       => $userId,
            'car_id'        => $carId,
            'type'          => $type,
            'path'          => $path,
            'original_name' => $file->getClientOriginalName(),
            'status'        => 'pending',
        ]);
    }

    public function read(IdentityDocument $document): string
    {
        return Crypt::decryptString(Storage::disk(self::DISK)->get($document->path));
    }
}
