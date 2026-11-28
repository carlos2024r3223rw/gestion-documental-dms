<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class DocumentUploadSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_html_disguised_as_pdf_is_rejected_before_creating_a_document(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->post(route('documents.store'), [
            'title' => 'Untrusted upload',
            'file' => UploadedFile::fake()->createWithContent(
                'payload.pdf',
                '<html><script>alert(1)</script></html>'
            ),
        ]);

        $response->assertSessionHasErrors('file');
        $this->assertDatabaseCount('documents', 0);
    }
}
