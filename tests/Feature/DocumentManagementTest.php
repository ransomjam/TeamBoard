<?php

namespace Tests\Feature;

use App\Enums\DocumentCategory;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_employee_can_upload_and_download_document_from_private_storage(): void
    {
        Storage::fake('local');
        $employee = User::factory()->create();

        $file = UploadedFile::fake()->create('staff-policy.pdf', 120, 'application/pdf');

        $response = $this->actingAs($employee)->post('/documents', [
            'title' => 'Staff Policy 2026',
            'description' => 'Updated staff policy document.',
            'category' => DocumentCategory::Policy->value,
            'file' => $file,
        ]);

        $document = Document::where('title', 'Staff Policy 2026')->firstOrFail();
        $response->assertRedirect(route('documents.show', $document));

        Storage::disk('local')->assertExists($document->file_path);
        $this->assertStringStartsWith('documents/', $document->file_path);
        $this->assertNotSame('documents/staff-policy.pdf', $document->file_path);

        $this->actingAs($employee)
            ->get(route('documents.download', $document))
            ->assertOk()
            ->assertDownload('staff-policy.pdf');
    }

    public function test_guests_cannot_download_or_view_documents(): void
    {
        $document = Document::factory()->create();

        $this->get('/documents')->assertRedirect('/login');
        $this->get(route('documents.download', $document))->assertRedirect('/login');
    }

    public function test_document_upload_rejects_disallowed_file_types(): void
    {
        Storage::fake('local');
        $employee = User::factory()->create();

        $badFile = UploadedFile::fake()->create('malware.exe', 50, 'application/x-msdownload');

        $this->actingAs($employee)
            ->post('/documents', [
                'title' => 'Suspicious Binary',
                'category' => DocumentCategory::Other->value,
                'file' => $badFile,
            ])
            ->assertSessionHasErrors('file');
    }

    public function test_employee_cannot_delete_another_employees_document_but_admin_can(): void
    {
        Storage::fake('local');
        $uploader = User::factory()->create();
        $otherEmployee = User::factory()->create();
        $admin = User::factory()->administrator()->create();

        Storage::disk('local')->put('documents/sample.pdf', 'pdf-contents');
        $document = Document::factory()->for($uploader, 'uploader')->create([
            'file_path' => 'documents/sample.pdf',
        ]);

        $this->actingAs($otherEmployee)
            ->delete(route('documents.destroy', $document))
            ->assertForbidden();

        Storage::disk('local')->assertExists('documents/sample.pdf');

        $this->actingAs($admin)
            ->delete(route('documents.destroy', $document))
            ->assertRedirect(route('documents.index'));

        $this->assertDatabaseMissing('documents', ['id' => $document->id]);
        Storage::disk('local')->assertMissing('documents/sample.pdf');
    }

    public function test_documents_can_be_searched_by_title_and_filtered_by_category(): void
    {
        $employee = User::factory()->create();

        Document::factory()->for($employee, 'uploader')->create([
            'title' => 'Travel Expense Template',
            'category' => DocumentCategory::Template,
        ]);
        Document::factory()->for($employee, 'uploader')->create([
            'title' => 'IT Security Guide',
            'category' => DocumentCategory::Guide,
        ]);

        $this->actingAs($employee)
            ->get('/documents?search=Travel&category=template')
            ->assertOk()
            ->assertSee('Travel Expense Template')
            ->assertDontSee('IT Security Guide');
    }

    public function test_document_list_empty_state_reflects_active_filters_and_displays_readable_sizes(): void
    {
        $employee = User::factory()->create();

        $this->actingAs($employee)
            ->get('/documents')
            ->assertOk()
            ->assertSee('No shared documents yet')
            ->assertDontSee('No documents match your filters');

        $this->actingAs($employee)
            ->get('/documents?search=missing')
            ->assertOk()
            ->assertSee('No documents match your filters');

        Document::factory()->for($employee, 'uploader')->create([
            'title' => 'Quarterly Report',
            'file_size' => 1_572_864,
        ]);

        $this->actingAs($employee)
            ->get('/documents')
            ->assertOk()
            ->assertSee('Quarterly Report')
            ->assertSee('1.5 MB');
    }
}
