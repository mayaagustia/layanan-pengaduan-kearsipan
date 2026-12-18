<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Pengaduan;
use App\Models\SurveiKepuasan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SurveyTest extends TestCase
{
    use RefreshDatabase;

    private function complaint(string $status = 'Selesai', string $token = 'survey-test-token'): Pengaduan
    {
        $category = Kategori::create([
            'name' => 'Kategori Survei',
            'slug' => 'kategori-survei-' . $token,
            'is_active' => true,
        ]);

        return Pengaduan::create([
            'ticket_number' => 'ADU-202611-' . random_int(1000, 9999),
            'reporter_name' => 'Pelapor Survei',
            'reporter_email' => 'survei@example.com',
            'reporter_phone' => '081234567890',
            'reporter_position' => 'Staf',
            'institution_name' => 'Instansi Survei',
            'institution_type' => 'OPD Provinsi',
            'kategori_id' => $category->id,
            'title' => 'Pengaduan untuk pengujian survei',
            'description' => 'Uraian pengaduan ini digunakan untuk pengujian alur survei kepuasan.',
            'incident_date' => now()->toDateString(),
            'priority' => 'Sedang',
            'status' => $status,
            'survey_token' => $token,
            'resolved_at' => $status === 'Selesai' ? now() : null,
        ]);
    }

    private function answers(int $value = 3): array
    {
        $answers = [];
        foreach (array_keys(config('skm.elements')) as $element) {
            $answers[$element] = $value;
        }

        return $answers;
    }

    public function test_completed_complaint_can_submit_all_nine_skm_answers_once(): void
    {
        $complaint = $this->complaint();

        $this->get(route('survei.show', $complaint->survey_token))
            ->assertOk()
            ->assertSee('Persyaratan', false)
            ->assertSee('Sangat Tidak Puas')
            ->assertSee('layanan Dinas Kearsipan ini tidak dipungut biaya');

        $this->post(route('survei.store', $complaint->survey_token), [
            'answers' => $this->answers(4),
            'comment' => 'Pelayanan baik.',
        ])->assertRedirect(route('survei.thanks', $complaint->survey_token));

        $this->assertDatabaseCount('survei_kepuasans', 1);
        $this->assertDatabaseCount('survei_jawaban', 9);
        $this->assertDatabaseHas('survei_jawaban', [
            'unsur' => 'sarana_prasarana',
            'nilai' => 4,
        ]);

        $this->get(route('survei.thanks', $complaint->survey_token))
            ->assertOk()
            ->assertSee('Terima kasih atas masukan Anda');

        $this->get(route('survei.show', $complaint->survey_token))
            ->assertOk()
            ->assertSee('survei untuk pengaduan ini sudah pernah diisi');
        $this->post(route('survei.store', $complaint->survey_token), [
            'answers' => $this->answers(2),
        ])->assertRedirect(route('survei.show', $complaint->survey_token));

        $this->assertDatabaseCount('survei_kepuasans', 1);
        $this->assertDatabaseCount('survei_jawaban', 9);
    }

    public function test_survey_requires_all_nine_answers_and_values_from_one_to_four(): void
    {
        $complaint = $this->complaint(token: 'survey-validation-token');
        $answers = $this->answers();
        unset($answers['biaya_tarif']);
        $answers['waktu_penyelesaian'] = 5;

        $this->from(route('survei.show', $complaint->survey_token))
            ->post(route('survei.store', $complaint->survey_token), ['answers' => $answers])
            ->assertRedirect(route('survei.show', $complaint->survey_token))
            ->assertSessionHasErrors([
                'answers.biaya_tarif',
                'answers.waktu_penyelesaian',
            ]);

        $this->assertDatabaseCount('survei_kepuasans', 0);
    }

    public function test_invalid_token_and_unfinished_complaint_show_friendly_messages(): void
    {
        $this->get(route('survei.show', 'unknown-survey-token'))
            ->assertOk()
            ->assertSee('Tautan survei tidak valid');

        $complaint = $this->complaint('Diproses', 'survey-not-completed');
        $this->get(route('survei.show', $complaint->survey_token))
            ->assertOk()
            ->assertSee('Survei dapat diisi setelah pengaduan Anda berstatus Selesai');

        $this->post(route('survei.store', $complaint->survey_token), [
            'answers' => $this->answers(),
        ])->assertRedirect(route('survei.show', $complaint->survey_token));
        $this->assertDatabaseCount('survei_kepuasans', 0);

        $this->get(route('survei.thanks', 'unknown-survey-token'))
            ->assertRedirect(route('survei.show', 'unknown-survey-token'));
    }
}
