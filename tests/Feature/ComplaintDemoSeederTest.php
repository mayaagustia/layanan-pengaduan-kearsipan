<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\JenisLayanan;
use App\Models\Kategori;
use Database\Seeders\BidangSeeder;
use Database\Seeders\ComplaintDemoSeeder;
use Database\Seeders\JenisLayananSeeder;
use Database\Seeders\KategoriSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComplaintDemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_complaints_reach_150_and_are_spread_across_twelve_months(): void
    {
        $this->seed([
            BidangSeeder::class,
            JenisLayananSeeder::class,
            KategoriSeeder::class,
            UserSeeder::class,
        ]);

        $this->seed(ComplaintDemoSeeder::class);

        $complaints = Pengaduan::all();
        $monthCounts = $complaints
            ->groupBy(fn (Pengaduan $pengaduan) => $pengaduan->created_at->format('Y-m'))
            ->map->count();

        $this->assertCount(150, $complaints);
        $this->assertCount(12, $monthCounts);
        $this->assertLessThanOrEqual(13, $monthCounts->max());
        $this->assertGreaterThanOrEqual(12, $monthCounts->min());
        $this->assertGreaterThan(1, $complaints->pluck('jenis_layanan_id')->unique()->count());
        $this->assertGreaterThan(1, $complaints->pluck('kategori_id')->unique()->count());
    }

    public function test_demo_seeder_preserves_existing_complaints_and_does_not_exceed_target(): void
    {
        $this->seed([
            BidangSeeder::class,
            JenisLayananSeeder::class,
            KategoriSeeder::class,
            UserSeeder::class,
        ]);

        $existing = Pengaduan::create([
            'ticket_number' => 'ADU-202412-9999',
            'reporter_name' => 'Pelapor Lama',
            'reporter_email' => 'existing@example.com',
            'reporter_phone' => '081234567890',
            'reporter_position' => 'Staf',
            'institution_name' => 'Instansi Lama',
            'institution_type' => 'OPD Provinsi',
            'jenis_layanan_id' => JenisLayanan::firstOrFail()->id,
            'kategori_id' => Kategori::firstOrFail()->id,
            'title' => 'Pengaduan yang sudah ada',
            'description' => 'Data ini harus tetap dipertahankan.',
            'incident_date' => now()->toDateString(),
            'priority' => 'Sedang',
            'status' => 'Baru',
            'survey_token' => 'existing-demo-seeder-test',
        ]);

        $this->seed(ComplaintDemoSeeder::class);

        $this->assertDatabaseCount('pengaduans', 150);
        $this->assertDatabaseHas('pengaduans', ['id' => $existing->id]);
    }
}
