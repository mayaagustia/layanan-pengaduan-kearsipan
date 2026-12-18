<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Pengaduan;
use App\Models\RiwayatStatus;
use App\Services\PengaduanService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PengaduanResolutionDaysTest extends TestCase
{
    use RefreshDatabase;

    private function createComplaint(string $createdAt, string $resolvedAt): Pengaduan
    {
        $category = Kategori::create([
            'name' => 'Kategori Uji',
            'slug' => 'kategori-uji',
            'is_active' => true,
        ]);

        $complaint = Pengaduan::create([
            'ticket_number' => 'ADU-202611-' . random_int(1000, 9999),
            'reporter_name' => 'Pelapor Uji',
            'reporter_email' => 'pelapor-uji@example.com',
            'reporter_phone' => '08123456789',
            'reporter_position' => 'Staf',
            'institution_name' => 'Instansi Uji',
            'institution_type' => 'OPD Provinsi',
            'jenis_layanan_id' => \App\Models\JenisLayanan::where('slug', 'lainnya')->value('id'),
            'kategori_id' => $category->id,
            'title' => 'Pengujian durasi penyelesaian',
            'description' => 'Pengaduan untuk pengujian penghitungan durasi hari kerja.',
            'incident_date' => substr($createdAt, 0, 10),
            'priority' => 'Sedang',
            'status' => 'Selesai',
            'survey_token' => 'token-' . random_int(1000, 9999),
            'created_at' => $createdAt,
            'resolved_at' => $resolvedAt,
        ]);

        DB::table('pengaduans')->where('id', $complaint->id)->update([
            'created_at' => $createdAt,
        ]);

        return $complaint->fresh();
    }

    public function test_resolution_days_skip_weekends(): void
    {
        $complaint = $this->createComplaint('2026-11-06 09:00:00', '2026-11-09 09:00:00');

        $this->assertSame(1, app(PengaduanService::class)->calculateResolutionDays($complaint));
    }

    public function test_resolution_days_subtract_time_waiting_for_additional_information(): void
    {
        $complaint = $this->createComplaint('2026-11-06 09:00:00', '2026-11-13 09:00:00');
        RiwayatStatus::create([
            'pengaduan_id' => $complaint->id,
            'from_status' => 'Diproses',
            'to_status' => 'Perlu Data Tambahan',
            'created_at' => '2026-11-09 09:00:00',
        ]);
        RiwayatStatus::create([
            'pengaduan_id' => $complaint->id,
            'from_status' => 'Perlu Data Tambahan',
            'to_status' => 'Diproses',
            'created_at' => '2026-11-11 09:00:00',
        ]);

        $this->assertSame(3, app(PengaduanService::class)->calculateResolutionDays($complaint));
    }

    public function test_completing_a_complaint_persists_resolution_days_and_sla_result(): void
    {
        Mail::fake();
        Carbon::setTestNow('2026-11-09 09:00:00');

        try {
            $complaint = $this->createComplaint('2026-11-06 09:00:00', '2026-11-09 09:00:00');
            $complaint->status = 'Diproses';
            $complaint->resolved_at = null;
            $complaint->save();

            $updated = app(PengaduanService::class)->updateStatus($complaint, ['status' => 'Selesai']);

            $this->assertSame(1, $updated->resolution_days);
            $this->assertTrue($updated->resolved_on_time);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_completing_a_complaint_succeeds_when_completion_email_fails(): void
    {
        Carbon::setTestNow('2026-11-09 09:00:00');
        Mail::shouldReceive('to')
            ->once()
            ->andThrow(new \RuntimeException('SMTP unavailable'));
        Log::shouldReceive('warning')->once();

        try {
            $complaint = $this->createComplaint('2026-11-06 09:00:00', '2026-11-09 09:00:00');
            $complaint->status = 'Diproses';
            $complaint->resolved_at = null;
            $complaint->save();

            $updated = app(PengaduanService::class)->updateStatus($complaint, ['status' => 'Selesai']);

            $this->assertSame('Selesai', $updated->status);
            $this->assertDatabaseHas('pengaduans', [
                'id' => $complaint->id,
                'status' => 'Selesai',
            ]);
        } finally {
            Carbon::setTestNow();
        }
    }
}
