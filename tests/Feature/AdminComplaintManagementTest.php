<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\JenisLayanan;
use App\Models\Kategori;
use App\Models\Pengaduan;
use App\Models\SurveiKepuasan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminComplaintManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin Pengujian',
            'email' => 'admin-test@example.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
    }

    protected function createComplaint(
        string $ticketNumber = 'ADU-202611-9999',
        string $categoryName = 'Kategori Pengujian'
    ): Pengaduan
    {
        $kategori = Kategori::create([
            'name' => $categoryName,
            'slug' => \Illuminate\Support\Str::slug($categoryName),
            'is_active' => true,
        ]);
        $bidang = Bidang::firstOrCreate(['name' => 'Bidang Pengujian']);

        return Pengaduan::create([
            'ticket_number' => $ticketNumber,
            'reporter_name' => 'Pelapor Pengujian',
            'reporter_email' => 'pelapor@example.com',
            'reporter_phone' => '081234567890',
            'reporter_position' => 'Staf',
            'institution_name' => 'Instansi Pengujian',
            'institution_type' => 'OPD Provinsi',
            'kategori_id' => $kategori->id,
            'title' => 'Pengujian pengelolaan pengaduan',
            'description' => 'Isi pengaduan untuk menguji alur panel pengelola.',
            'incident_date' => now()->toDateString(),
            'priority' => 'Sedang',
            'status' => 'Baru',
            'survey_token' => 'admin-test-token-' . str_replace('-', '', $ticketNumber),
            'due_resolution_at' => now()->addWeekdays(14),
        ]);
    }

    public function test_admin_is_directed_to_the_internal_panel_and_can_open_complaint_management(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Meja kerja Administrator')
            ->assertSee('Pengaduan terbaru')
            ->assertSee('Kelola semua pengaduan')
            ->assertSee('Panel Internal')
            ->assertDontSee('Tentang');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertDontSee('<canvas', false)
            ->assertSee('Lihat visualisasi data');

        $this->actingAs($admin)
            ->get(route('admin.pengaduan.index'))
            ->assertOk()
            ->assertSee('Daftar pengaduan masuk')
            ->assertSee('sticky top-24 z-40', false)
            ->assertSee('background-color: #E8F1E9', false)
            ->assertSee('Tampilkan filter')
            ->assertSee('Pencarian')
            ->assertSee('Status')
            ->assertSee('Dari tanggal')
            ->assertSee('Jenis layanan');
    }

    public function test_public_navigation_does_not_expose_admin_login_and_guest_admin_access_uses_internal_login(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Masuk Pengguna')
            ->assertDontSee(route('admin.login'))
            ->assertDontSee('Panel Internal');

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->create(['role' => User::ROLE_PUBLIC]))
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_administrator_can_filter_visualization_by_year_and_month_range(): void
    {
        $leader = User::create([
            'name' => 'Administrator Pengujian',
            'email' => 'administrator-test@example.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMINISTRATOR,
        ]);
        $insideFirst = $this->createComplaint();
        $insideLast = Pengaduan::create(array_merge($insideFirst->only([
            'reporter_name',
            'reporter_email',
            'reporter_phone',
            'reporter_position',
            'institution_name',
            'institution_type',
            'kategori_id',
            'title',
            'description',
            'incident_date',
            'priority',
            'status',
            'survey_token',
            'due_resolution_at',
        ]), [
            'ticket_number' => 'ADU-202611-9998',
            'survey_token' => 'admin-test-token-2',
        ]));
        $outside = Pengaduan::create(array_merge($insideFirst->only([
            'reporter_name',
            'reporter_email',
            'reporter_phone',
            'reporter_position',
            'institution_name',
            'institution_type',
            'kategori_id',
            'title',
            'description',
            'incident_date',
            'priority',
            'status',
            'survey_token',
            'due_resolution_at',
        ]), [
            'ticket_number' => 'ADU-202611-9997',
            'survey_token' => 'admin-test-token-3',
        ]));

        DB::table('pengaduans')->where('id', $insideFirst->id)->update(['created_at' => '2023-03-15 10:00:00']);
        DB::table('pengaduans')->where('id', $insideLast->id)->update(['created_at' => '2023-06-15 10:00:00']);
        DB::table('pengaduans')->where('id', $outside->id)->update(['created_at' => '2023-01-15 10:00:00']);
        SurveiKepuasan::create(['pengaduan_id' => $insideFirst->id, 'rating' => 5]);
        SurveiKepuasan::create(['pengaduan_id' => $outside->id, 'rating' => 1]);

        $this->actingAs($leader)
            ->get(route('admin.visualisasi'))
            ->assertOk()
            ->assertSee('Visualisasi Pengaduan dan Kepuasan Masyarakat')
            ->assertSee('Panel Internal')
            ->assertDontSee('Masuk Pengguna')
            ->assertSee('lg:grid-cols-4', false)
            ->assertSee('Pilih satu dari lima tahun terakhir');

        $this->actingAs($leader)
            ->getJson(route('admin.visualisasi.data', [
                'year' => 2023,
                'start_month' => 3,
                'end_month' => 6,
            ]))
            ->assertOk()
            ->assertJsonPath('cards.total', 2)
            ->assertJsonPath('monthly.labels', ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'])
            ->assertJsonPath('monthly.values', [0, 0, 1, 0, 0, 1, 0, 0, 0, 0, 0, 0])
            ->assertJsonPath('period.start', '2023-03-01')
            ->assertJsonPath('period.end', '2023-06-30')
            ->assertJsonPath('cards.respondent_count', 0);
    }

    public function test_admin_can_change_complaint_status_and_assign_a_handling_unit(): void
    {
        $admin = $this->createAdmin();
        $complaint = $this->createComplaint();
        $bidang = Bidang::firstOrCreate(['name' => 'Bidang Disposisi']);

        $this->actingAs($admin)
            ->post(route('admin.pengaduan.update-status', $complaint), [
                'status' => 'Diproses',
                'bidang_id' => $bidang->id,
                'priority' => 'Tinggi',
                'note' => 'Ditindaklanjuti petugas.',
            ])
            ->assertRedirect(route('admin.pengaduan.show', $complaint));

        $this->actingAs($admin)
            ->get(route('admin.pengaduan.show', $complaint))
            ->assertOk()
            ->assertSee('Lainnya')
            ->assertSee('Kategori Pengujian')
            ->assertSee('Prioritas: Tinggi')
            ->assertDontSee('Catatan internal')
            ->assertSee('name="priority"', false)
            ->assertDontSee('name="note"', false)
            ->assertSee('name="response"', false);

        $this->assertDatabaseHas('pengaduans', [
            'id' => $complaint->id,
            'status' => 'Diproses',
            'bidang_id' => $bidang->id,
            'priority' => 'Tinggi',
        ]);
        $this->assertDatabaseHas('riwayat_statuses', [
            'pengaduan_id' => $complaint->id,
            'to_status' => 'Diproses',
            'note' => null,
        ]);
    }

    public function test_admin_downloads_attachments_from_the_configured_storage_disk(): void
    {
        $admin = $this->createAdmin();
        $complaint = $this->createComplaint();
        config(['filesystems.default' => 's3']);
        Storage::fake('s3');
        $path = 'private/lampiran/' . $complaint->id . '/bukti.pdf';
        Storage::disk('s3')->put($path, 'Private attachment');
        $lampiran = $complaint->lampirans()->create([
            'original_name' => 'bukti-asli.pdf',
            'path' => $path,
            'mime' => 'application/pdf',
            'size' => strlen('Private attachment'),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.pengaduan.lampiran.download', [$complaint, $lampiran]))
            ->assertOk()
            ->assertDownload('bukti-asli.pdf')
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_admin_cannot_change_reported_service_or_category_from_follow_up(): void
    {
        $admin = $this->createAdmin();
        $complaint = $this->createComplaint();
        $service = JenisLayanan::where('slug', 'layanan-helpdesk-srikandi')->firstOrFail();
        $category = Kategori::create([
            'name' => 'Kategori Pengujian Baru',
            'slug' => 'kategori-pengujian-baru',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.pengaduan.update-status', $complaint), [
                'status' => 'Baru',
                'jenis_layanan_id' => $service->id,
                'kategori_id' => $category->id,
            ])
            ->assertRedirect(route('admin.pengaduan.show', $complaint));

        $this->actingAs($admin)
            ->get(route('admin.pengaduan.show', $complaint))
            ->assertOk()
            ->assertSee($complaint->jenisLayanan->name)
            ->assertSee($complaint->kategori->name)
            ->assertDontSee('name="jenis_layanan_id"', false)
            ->assertDontSee('name="kategori_id"', false)
            ->assertSee('name="status"', false);

        $this->assertDatabaseHas('pengaduans', [
            'id' => $complaint->id,
            'jenis_layanan_id' => $complaint->jenis_layanan_id,
            'kategori_id' => $complaint->kategori_id,
        ]);
        $this->assertDatabaseMissing('riwayat_statuses', [
            'pengaduan_id' => $complaint->id,
            'is_internal' => true,
        ]);
    }

    public function test_admin_can_filter_complaints_by_service_and_category(): void
    {
        $admin = $this->createAdmin();
        $otherComplaint = $this->createComplaint();
        $service = JenisLayanan::where('slug', 'layanan-peminjaman-arsip')->firstOrFail();
        $category = Kategori::create([
            'name' => 'Kategori Filter',
            'slug' => 'kategori-filter',
            'is_active' => true,
        ]);
        $matchingComplaint = $this->createComplaint('ADU-202611-9998', 'Kategori Pengujian Filter');
        $matchingComplaint->update([
            'title' => 'Pengaduan yang sesuai filter',
            'jenis_layanan_id' => $service->id,
            'kategori_id' => $category->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.pengaduan.index', [
                'jenis_layanan_id' => $service->id,
                'kategori_id' => $category->id,
            ]))
            ->assertOk()
            ->assertSee($matchingComplaint->ticket_number)
            ->assertDontSee($otherComplaint->ticket_number);
    }

    public function test_service_type_crud_is_administrator_only_and_used_services_cannot_be_deleted(): void
    {
        $admin = $this->createAdmin();
        $publicUser = User::factory()->create(['role' => User::ROLE_PUBLIC]);

        $this->actingAs($publicUser)->get(route('admin.jenis-layanan.index'))->assertForbidden();

        $this->actingAs($admin)
            ->post(route('admin.jenis-layanan.store'), [
                'name' => 'Layanan Baru Pengujian',
                'urutan' => 10,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.jenis-layanan.index'));

        $service = JenisLayanan::where('name', 'Layanan Baru Pengujian')->firstOrFail();
        $this->assertSame('layanan-baru-pengujian', $service->slug);
        $this->actingAs($admin)
            ->get(route('admin.jenis-layanan.index'))
            ->assertOk()
            ->assertSee('sticky top-24 z-40', false)
            ->assertSee('background-color: #E8F1E9', false)
            ->assertSee('Tampilkan form')
            ->assertSee('Tambah jenis layanan')
            ->assertSee($service->name);
        $this->actingAs($admin)
            ->get(route('admin.jenis-layanan.edit', $service))
            ->assertOk()
            ->assertSee('Ubah Jenis Layanan');

        $this->actingAs($admin)
            ->put(route('admin.jenis-layanan.update', $service), [
                'name' => 'Layanan Baru Pengujian Revisi',
                'urutan' => 11,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.jenis-layanan.index'));
        $service->refresh();
        $this->assertSame('layanan-baru-pengujian-revisi', $service->slug);

        $complaint = $this->createComplaint();
        $complaint->update(['jenis_layanan_id' => $service->id]);

        $this->actingAs($admin)
            ->delete(route('admin.jenis-layanan.destroy', $service))
            ->assertRedirect(route('admin.jenis-layanan.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('jenis_layanan', ['id' => $service->id]);
    }
}
