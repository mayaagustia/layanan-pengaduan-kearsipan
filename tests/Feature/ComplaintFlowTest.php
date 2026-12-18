<?php

namespace Tests\Feature;

use App\Models\Bidang;
use App\Models\Kategori;
use App\Models\JenisLayanan;
use App\Models\Lampiran;
use App\Models\Pengaduan;
use App\Models\SurveiJawaban;
use App\Models\SurveiKepuasan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComplaintFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function createCategoryAndBidang(): array
    {
        $kategori = Kategori::create([
            'name' => 'Tes kategori',
            'slug' => 'tes-kategori',
            'is_active' => true,
        ]);

        $bidang = Bidang::create([
            'name' => 'Tes bidang',
        ]);

        return [$kategori->id, $bidang->id];
    }

    public function test_public_dashboard_is_accessible(): void
    {
        $response = $this->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Visualisasi Pengaduan dan Kepuasan Masyarakat');
    }

    public function test_home_omits_service_cards_and_summary_cards(): void
    {
        $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Layanan Kami')
        ->assertDontSee('Layanan Peminjaman Arsip')
        ->assertDontSee('Total pengaduan')
        ->assertDontSee('Indeks Kepuasan Masyarakat')
        ->assertDontSee('Gangguan Sistem/Aplikasi');
    }

    public function test_dashboard_data_returns_json_payload(): void
    {
        [$kategoriId, $bidangId] = $this->createCategoryAndBidang();

        Pengaduan::create([
            'ticket_number' => 'ADU-202501-0001',
            'reporter_name' => 'Budi Santoso',
            'reporter_email' => 'budi@example.com',
            'reporter_phone' => '081234567890',
            'reporter_position' => 'Staf',
            'institution_name' => 'Dinas Pendidikan',
            'institution_type' => 'OPD Provinsi',
            'kategori_id' => $kategoriId,
            'title' => 'Uji dashboard',
            'description' => 'Deskripsi pengaduan untuk uji dashboard.',
            'incident_date' => now()->toDateString(),
            'location' => 'Palembang',
            'priority' => 'Sedang',
            'status' => 'Baru',
            'bidang_id' => $bidangId,
            'survey_token' => 'token-1',
            'due_verification_at' => now()->addWeekdays(3),
            'due_resolution_at' => now()->addWeekdays(10),
        ]);

        $response = $this->getJson('/dashboard/data?year=' . now()->year);

        $response->assertOk();
        $response->assertJsonStructure([
            'cards' => ['total', 'completed', 'completed_percent', 'avg_resolution_days', 'ikm', 'quality', 'respondent_count'],
            'monthly' => ['labels', 'values', 'peak_month', 'peak_count', 'peak_change'],
            'categories' => ['items'],
            'status' => ['labels', 'values'],
            'resolution' => ['labels', 'values', 'target_days', 'on_time_percent'],
            'skm' => ['ikm', 'quality', 'respondent_count', 'elements'],
            'services' => ['items'],
            'empty',
        ]);

        $response->assertJsonPath('monthly.labels.0', 'Jan')
            ->assertJsonPath('monthly.labels.11', 'Des')
            ->assertJsonPath('cards.total', 1)
            ->assertJsonPath('status.labels', ['Belum Diproses', 'Diproses', 'Selesai']);
    }

    public function test_status_lookup_returns_matching_complaint(): void
    {
        [$kategoriId, $bidangId] = $this->createCategoryAndBidang();

        $pengaduan = Pengaduan::create([
            'ticket_number' => 'ADU-202501-0002',
            'reporter_name' => 'Citra',
            'reporter_email' => 'citra@example.com',
            'reporter_phone' => '082345678901',
            'reporter_position' => 'Pegawai',
            'institution_name' => 'Perusahaan XYZ',
            'institution_type' => 'Perusahaan',
            'kategori_id' => $kategoriId,
            'title' => 'Cek status',
            'description' => 'Data untuk status lookup.',
            'incident_date' => now()->toDateString(),
            'location' => 'Lubuklinggau',
            'priority' => 'Sedang',
            'status' => 'Diproses',
            'bidang_id' => $bidangId,
            'survey_token' => 'token-2',
            'due_verification_at' => now()->addWeekdays(3),
            'due_resolution_at' => now()->addWeekdays(7),
        ]);

        $pengaduan->riwayatStatus()->create([
            'from_status' => null,
            'to_status' => 'Diproses',
            'note' => 'Pengaduan sedang ditangani.',
            'is_internal' => false,
            'created_at' => Carbon::create(2026, 11, 7, 13, 52, 0, 'UTC'),
        ]);

        $response = $this->post('/cek-status', [
            'ticket_number' => 'ADU-202501-0002',
            'reporter_email' => 'citra@example.com',
        ]);

        $response->assertOk();
        $response->assertSee('Pelacakan pengaduan')
            ->assertSee('07 November 2026, 20:52 WIB')
            ->assertSee('ADU-202501-0002');
    }

    public function test_complaint_form_and_status_tracking_are_separate_pages(): void
    {
        $this->get(route('pengaduan'))
            ->assertOk()
            ->assertSee('Sampaikan pengaduan Anda')
            ->assertDontSee('Pelacakan pengaduan');

        $this->get(route('cek-status'))
            ->assertOk()
            ->assertSee('Pelacakan pengaduan')
            ->assertSee('Nomor tiket')
            ->assertDontSee('Sampaikan pengaduan Anda');
    }

    public function test_public_complaint_form_requires_a_service_type(): void
    {
        $kategori = Kategori::create([
            'name' => 'Tes kategori form',
            'slug' => 'tes-kategori-form',
            'is_active' => true,
        ]);

        $this->get(route('pengaduan'))
            ->assertOk()
            ->assertSee('Jenis Layanan yang Dikeluhkan')
            ->assertSee('Kategori Masalah')
            ->assertDontSee('Judul');

        $this->get(route('tentang'))
            ->assertOk()
            ->assertSee('Layanan Kami')
            ->assertSee('Fasilitasi Pemusnahan Arsip')
            ->assertDontSee('9. Lainnya');

        $this->from(route('pengaduan'))
            ->post(route('pengaduan.store'), [
                'reporter_name' => 'Pelapor Tes',
                'institution_name' => 'Instansi Tes',
                'institution_type' => 'OPD Provinsi',
                'reporter_position' => 'Staf',
                'reporter_email' => 'pelapor@example.com',
                'reporter_phone' => '081234567890',
                'kategori_id' => $kategori->id,
                'title' => 'Uji validasi jenis layanan',
                'description' => 'Uraian pengaduan ini memiliki panjang lebih dari tiga puluh karakter.',
                'incident_date' => now()->toDateString(),
                'agree' => 1,
            ])
            ->assertRedirect(route('pengaduan'))
            ->assertSessionHasErrors('jenis_layanan_id');
    }

    public function test_complaint_submission_uses_the_default_private_storage_disk_when_email_fails(): void
    {
        $kategori = Kategori::create([
            'name' => 'Tes kategori lampiran',
            'slug' => 'tes-kategori-lampiran',
            'is_active' => true,
        ]);
        $service = JenisLayanan::where('slug', 'lainnya')->firstOrFail();
        config(['filesystems.default' => 's3']);
        Storage::fake('s3');
        Mail::shouldReceive('to')
            ->once()
            ->andThrow(new \RuntimeException('SMTP unavailable'));
        Log::shouldReceive('warning')->once();

        $response = $this->post(route('pengaduan.store'), [
            'reporter_name' => 'Pelapor Tes',
            'institution_name' => 'Instansi Tes',
            'institution_type' => 'OPD Provinsi',
            'reporter_position' => 'Staf',
            'reporter_email' => 'pelapor@example.com',
            'reporter_phone' => '081234567890',
            'jenis_layanan_id' => $service->id,
            'kategori_id' => $kategori->id,
            'description' => 'Uraian pengaduan ini digunakan untuk menguji penyimpanan lampiran.',
            'incident_date' => now()->toDateString(),
            'lampiran' => [UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf')],
            'agree' => 1,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseCount('pengaduans', 1);
        $this->assertDatabaseHas('pengaduans', [
            'title' => 'Uraian pengaduan ini digunakan untuk menguji penyimpanan lampiran.',
        ]);
        $this->assertDatabaseCount('lampirans', 1);

        $lampiran = Lampiran::firstOrFail();
        $this->assertStringStartsWith('private/lampiran/' . $lampiran->pengaduan_id . '/', $lampiran->path);
        Storage::disk('s3')->assertExists($lampiran->path);
    }

    public function test_dashboard_data_filters_by_selected_month_and_returns_empty_state(): void
    {
        $this->getJson('/dashboard/data?year=' . now()->year . '&month=4')
            ->assertOk()
            ->assertJsonPath('empty', true)
            ->assertJsonPath('cards.total', 0)
            ->assertJsonPath('monthly.values', array_fill(0, 12, 0));

        $this->getJson('/dashboard/data?year=' . (now()->year + 1))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('year');

        $this->getJson('/dashboard/data?year=' . (now()->year - 5))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('year');
    }

    public function test_dashboard_aggregates_status_resolution_skm_and_service_without_reporter_data(): void
    {
        $category = Kategori::create([
            'name' => 'Gangguan Sistem',
            'slug' => 'gangguan-sistem-dashboard',
            'is_active' => true,
        ]);
        $service = JenisLayanan::where('slug', 'layanan-helpdesk-srikandi')->firstOrFail();
        $completed = Pengaduan::create([
            'ticket_number' => 'ADU-' . now()->format('Ym') . '-9971',
            'reporter_name' => 'Nama Rahasia Dashboard',
            'reporter_email' => 'rahasia@example.com',
            'reporter_phone' => '081234567890',
            'reporter_position' => 'Staf',
            'institution_name' => 'Instansi Uji',
            'institution_type' => 'OPD Provinsi',
            'jenis_layanan_id' => $service->id,
            'kategori_id' => $category->id,
            'title' => 'Pengaduan selesai untuk analitik',
            'description' => 'Data anonim untuk pengujian agregasi dashboard baru.',
            'incident_date' => now()->toDateString(),
            'priority' => 'Sedang',
            'status' => 'Selesai',
            'survey_token' => 'dashboard-skm-complete-token',
            'resolved_at' => now(),
            'resolution_days' => 3,
            'resolved_on_time' => true,
        ]);
        DB::table('pengaduans')->where('id', $completed->id)->update([
            'created_at' => now()->setMonth(4)->startOfMonth()->addDays(2),
        ]);
        $survey = SurveiKepuasan::create([
            'pengaduan_id' => $completed->id,
            'comment' => 'Baik',
            'created_at' => now(),
        ]);
        foreach (array_keys(config('skm.elements')) as $element) {
            SurveiJawaban::create([
                'survei_id' => $survey->id,
                'unsur' => $element,
                'nilai' => 4,
            ]);
        }

        $rejected = Pengaduan::create([
            'ticket_number' => 'ADU-' . now()->format('Ym') . '-9972',
            'reporter_name' => 'Pelapor Ditolak',
            'reporter_email' => 'ditolak@example.com',
            'reporter_phone' => '081234567891',
            'reporter_position' => 'Staf',
            'institution_name' => 'Instansi Uji',
            'institution_type' => 'OPD Provinsi',
            'jenis_layanan_id' => $service->id,
            'kategori_id' => $category->id,
            'title' => 'Pengaduan ditolak',
            'description' => 'Data pengujian untuk kelompok status ditolak dashboard.',
            'incident_date' => now()->toDateString(),
            'priority' => 'Sedang',
            'status' => 'Ditolak',
            'survey_token' => 'dashboard-skm-rejected-token',
        ]);
        DB::table('pengaduans')->where('id', $rejected->id)->update([
            'created_at' => now()->setMonth(4)->startOfMonth()->addDays(3),
        ]);

        $response = $this->getJson('/dashboard/data?year=' . now()->year . '&month=4')
            ->assertOk()
            ->assertJsonPath('cards.total', 2)
            ->assertJsonPath('cards.completed', 1)
            ->assertJsonPath('cards.completed_percent', 50)
            ->assertJsonPath('cards.avg_resolution_days', 3)
            ->assertJsonPath('cards.ikm', 100)
            ->assertJsonPath('cards.quality.code', 'A')
            ->assertJsonPath('cards.respondent_count', 1)
            ->assertJsonPath('status.values', [0, 0, 1])
            ->assertJsonPath('status.rejected_count', 1)
            ->assertJsonPath('resolution.on_time_percent', 100)
            ->assertJsonPath('skm.elements.persyaratan.average', 4)
            ->assertJsonPath('services.items.0.label', $service->name)
            ->assertJsonPath('services.items.0.top_categories.0.label', $category->name);

        $this->assertStringNotContainsString('Nama Rahasia Dashboard', $response->getContent());

        $newComplaint = Pengaduan::create([
            'ticket_number' => 'ADU-' . now()->format('Ym') . '-9973',
            'reporter_name' => 'Pelapor Cache',
            'reporter_email' => 'cache@example.com',
            'reporter_phone' => '081234567892',
            'reporter_position' => 'Staf',
            'institution_name' => 'Instansi Uji',
            'institution_type' => 'OPD Provinsi',
            'jenis_layanan_id' => $service->id,
            'kategori_id' => $category->id,
            'title' => 'Pengaduan untuk uji cache',
            'description' => 'Pengaduan baru untuk memastikan cache analitik diperbarui.',
            'incident_date' => now()->toDateString(),
            'priority' => 'Sedang',
            'status' => 'Baru',
            'survey_token' => 'dashboard-skm-cache-token',
        ]);
        DB::table('pengaduans')->where('id', $newComplaint->id)->update([
            'created_at' => now()->setMonth(4)->startOfMonth()->addDays(4),
        ]);

        $this->getJson('/dashboard/data?year=' . now()->year . '&month=4')
            ->assertJsonPath('cards.total', 3)
            ->assertJsonPath('cards.respondent_count', 1);

        $newSurvey = SurveiKepuasan::create([
            'pengaduan_id' => $newComplaint->id,
            'comment' => null,
            'created_at' => now(),
        ]);
        foreach (array_keys(config('skm.elements')) as $element) {
            SurveiJawaban::create([
                'survei_id' => $newSurvey->id,
                'unsur' => $element,
                'nilai' => 3,
            ]);
        }

        $this->getJson('/dashboard/data?year=' . now()->year . '&month=4')
            ->assertJsonPath('cards.respondent_count', 2);
    }
}
