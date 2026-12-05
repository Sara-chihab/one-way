<?php

namespace App\Http\Controllers;

use App\Domain\Identity\Services\DocumentStorage;
use App\Models\IdentityDocument;

class DocumentController extends Controller
{
    public function __construct(private DocumentStorage $storage) {}

    public function show(IdentityDocument $document)
    {
        $this->authorize('view', $document);

        return response($this->storage->read($document))
            ->header('Content-Type', $this->mimeType($document->original_name))
            ->header('Content-Disposition', 'inline')
            ->header('Cache-Control', 'no-store');
    }

    /** La table n'a pas de colonne mime : on le déduit de l'extension d'origine. */
    private function mimeType(?string $name): string
    {
        return match (strtolower(pathinfo((string) $name, PATHINFO_EXTENSION))) {
            'pdf'         => 'application/pdf',
            'png'         => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            default       => 'application/octet-stream',
        };
    }
}
