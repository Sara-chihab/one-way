<?php

namespace App\Http\Controllers;

use App\Domain\Identity\Services\DocumentStorage;
use App\Models\Document;

class DocumentController extends Controller
{
    public function __construct(private DocumentStorage $storage) {}

    public function show(Document $document)
    {
        $this->authorize('view', $document);

        return response($this->storage->read($document))
            ->header('Content-Type', $document->mime)
            ->header('Content-Disposition', 'inline')
            ->header('Cache-Control', 'no-store');
    }
}
