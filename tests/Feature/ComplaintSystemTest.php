<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ComplaintSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_and_ticket_tracking_work(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);

        $complaint = Complaint::first();
        $this->get('/cek-tiket?ticket_code=' . $complaint->ticket_code)
            ->assertStatus(200)
            ->assertSee($complaint->title);
    }

    public function test_user_can_register_as_pelapor_and_submit_complaint_with_attachment(): void
    {
        Storage::fake('public');

        $response = $this->post('/register', [
            'name' => 'Mahasiswa Baru',
            'email' => 'maba@sipemas.test',
            'identity_number' => '241011400999',
            'phone' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $user = User::where('email', 'maba@sipemas.test')->firstOrFail();
        $this->assertSame('pelapor', $user->role);

        $category = Category::firstOrFail();
        $file = UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf');

        $createResponse = $this->actingAs($user)->post('/complaints', [
            'category_id' => $category->id,
            'title' => 'Kursi Kelas Patah',
            'location' => 'Gedung B R.201',
            'description' => 'Beberapa kursi di baris belakang patah sandarannya.',
            'attachment' => $file,
        ]);

        $complaint = Complaint::where('title', 'Kursi Kelas Patah')->firstOrFail();
        $createResponse->assertRedirect(route('complaints.show', $complaint));
        $this->assertNotNull($complaint->attachment);
        Storage::disk('public')->assertExists($complaint->attachment);
    }

    public function test_pelapor_cannot_view_others_complaint_or_staff_routes(): void
    {
        $pelapor1 = User::where('email', 'pelapor@sipemas.test')->firstOrFail();
        $pelapor2 = User::where('email', 'ahmad@sipemas.test')->firstOrFail();
        $otherComplaint = Complaint::where('user_id', $pelapor2->id)->firstOrFail();

        $this->actingAs($pelapor1)->get(route('complaints.show', $otherComplaint))->assertStatus(403);
        $this->actingAs($pelapor1)->get(route('reports.index'))->assertStatus(403);
        $this->actingAs($pelapor1)->get(route('categories.index'))->assertStatus(403);
        $this->actingAs($pelapor1)->get(route('users.index'))->assertStatus(403);
    }

    public function test_petugas_can_respond_update_status_and_export_pdf(): void
    {
        $petugas = User::where('email', 'petugas@sipemas.test')->firstOrFail();
        $complaint = Complaint::where('status', 'menunggu')->firstOrFail();

        $this->actingAs($petugas)
            ->post(route('complaints.responses.store', $complaint), [
                'status' => 'selesai',
                'message' => 'Lampu sudah diganti dengan yang baru.',
            ])
            ->assertRedirect(route('complaints.show', $complaint));

        $complaint->refresh();
        $this->assertSame('selesai', $complaint->status);
        $this->assertNotNull($complaint->resolved_at);

        $this->actingAs($petugas)->get(route('reports.index'))->assertStatus(200);
        $pdfResponse = $this->actingAs($petugas)->get(route('reports.pdf'));
        $pdfResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));

        // Petugas cannot access admin-only routes
        $this->actingAs($petugas)->get(route('categories.index'))->assertStatus(403);
        $this->actingAs($petugas)->get(route('users.index'))->assertStatus(403);
    }

    public function test_admin_can_manage_categories_and_users(): void
    {
        $admin = User::where('email', 'admin@sipemas.test')->firstOrFail();

        $this->actingAs($admin)->get(route('categories.index'))->assertStatus(200);
        $this->actingAs($admin)->post(route('categories.store'), [
            'name' => 'Parkir & Transportasi',
            'description' => 'Keluhan area parkir kampus.',
        ])->assertRedirect();

        $this->assertDatabaseHas('categories', ['name' => 'Parkir & Transportasi']);

        $this->actingAs($admin)->get(route('users.index'))->assertStatus(200);
        $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Petugas Baru',
            'email' => 'petugas2@sipemas.test',
            'role' => 'petugas',
            'password' => 'password123',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', ['email' => 'petugas2@sipemas.test', 'role' => 'petugas']);
    }
}
