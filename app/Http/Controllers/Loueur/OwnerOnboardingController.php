<?php

namespace App\Http\Controllers\Loueur;

use App\Domain\Identity\Services\DocumentStorage;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDocumentRequest;
use App\Models\User;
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
            'documents' => $user->documents()->get(['id', 'type', 'verified_at']),
        ]);
    }

    public function store(StoreDocumentRequest $request): RedirectResponse
    {
        $this->documents->store(
            $request->file('document'),
            User::class,
            $request->user()->id,
            $request->validated('type'),
        );

        return back()->with('success', 'Document envoyé.');
    }
}
