<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_loueur_can_upload_a_valid_document(): void
    {
        Storage::fake('documents');
        $owner = User::factory()->create(['role' => Role::Loueur]);

        $this->actingAs($owner)->post(route('loueur.documents.store'), [
            'type'     => 'cin',
            'document' => UploadedFile::fake()->create('cin.pdf', 200, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('documents', ['owner_id' => $owner->id, 'type' => 'cin']);
        Storage::disk('documents')->assertExists(Document::where('owner_id', $owner->id)->firstOrFail()->disk_path);
    }

    public function test_file_over_5_mb_is_rejected(): void
    {
        $owner = User::factory()->create(['role' => Role::Loueur]);

        $this->actingAs($owner)->post(route('loueur.documents.store'), [
            'type'     => 'cin',
            'document' => UploadedFile::fake()->create('cin.pdf', 6000, 'application/pdf'),
        ])->assertSessionHasErrors('document');
    }

    public function test_document_is_forbidden_to_other_clients(): void
    {
        $document = Document::factory()->create(['owner_type' => User::class, 'owner_id' => User::factory()->create()->id]);
        $intruder = User::factory()->create(['role' => Role::Client]);

        $this->actingAs($intruder)
            ->get(\URL::temporarySignedRoute('documents.show', now()->addMinutes(5), ['document' => $document]))
            ->assertForbidden();
    }
}
