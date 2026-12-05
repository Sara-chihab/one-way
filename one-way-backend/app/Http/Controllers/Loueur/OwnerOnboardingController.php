<?php

namespace App\Http\Controllers\Loueur;

use App\Domain\Identity\Services\DocumentStorage;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDocumentRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class OwnerOnboardingController extends Controller
{
    public function __construct(private DocumentStorage $documents) {}

    public function show(): Response
    {
        $user = request()->user();

        return Inertia::render('Loueur/Onboarding', [
            'documents' => $user->identityDocuments()->get(['id', 'type', 'status', 'validated_at']),
        ]);
    }

    public function store(StoreDocumentRequest $request): RedirectResponse
    {
        $this->documents->store(
            $request->file('document'),
            $request->user()->id,
            $request->validated('type'),
            $request->validated('car_id'),
        );

        return back()->with('success', 'Document envoyé.');
    }
}
