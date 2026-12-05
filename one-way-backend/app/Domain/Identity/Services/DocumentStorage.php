<?php

namespace App\Domain\Identity\Services;

use App\Domain\Identity\Enums\DocumentStatus;
use App\Models\IdentityDocument;
use App\Models\User;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Version minimale (stockage privé). PROPRIÉTAIRE : B, qui ajoute les URL signées.
 */
class DocumentStorage
{
    public function disk(): Filesystem
    {
        return Storage::disk(config('oneway.documents_disk', 'local'));
    }

    public function store(UploadedFile $file, string $directory): string
    {
        return (string) $this->disk()->putFile($directory, $file);
    }

    public function delete(?string $path): void
    {
        if ($path) {
            $this->disk()->delete($path);
        }
    }

    /** Remplace le document du même type (l’ancien fichier est supprimé). */
    public function replaceFor(User $user, string $type, UploadedFile $file, ?int $carId = null): IdentityDocument
    {
        IdentityDocument::query()
            ->where('user_id', $user->id)
            ->where('type', $type)
            ->where('car_id', $carId)
            ->get()
            ->each(function (IdentityDocument $old) {
                $this->delete($old->path);
                $old->delete();
            });

        return IdentityDocument::create([
            'user_id' => $user->id,
            'car_id' => $carId,
            'type' => $type,
            'path' => $this->store($file, 'documents/' . $user->id),
            'original_name' => $file->getClientOriginalName(),
            'status' => DocumentStatus::Pending->value,
        ]);
    }
}
