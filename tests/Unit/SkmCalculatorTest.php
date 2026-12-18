<?php

namespace Tests\Unit;

use App\Services\SkmCalculator;
use Tests\TestCase;

class SkmCalculatorTest extends TestCase
{
    public function test_it_calculates_equal_weight_skm_score_and_quality(): void
    {
        $answers = [];
        foreach (array_keys(config('skm.elements')) as $element) {
            $answers[] = ['unsur' => $element, 'nilai' => 3, 'survei_id' => 1];
            $answers[] = ['unsur' => $element, 'nilai' => 4, 'survei_id' => 2];
        }

        $result = app(SkmCalculator::class)->calculate($answers);

        $this->assertSame(3.5, $result['nrr_weighted']);
        $this->assertSame(87.5, $result['ikm']);
        $this->assertSame(['code' => 'B', 'label' => 'Baik'], $result['quality']);
        $this->assertSame(2, $result['respondent_count']);
        $this->assertSame(3.5, $result['average_per_element']['persyaratan']['average']);
    }

    public function test_quality_intervals_follow_configured_skm_boundaries(): void
    {
        $calculator = app(SkmCalculator::class);

        $this->assertSame('D', $calculator->qualityForIkm(64.99)['code']);
        $this->assertSame('C', $calculator->qualityForIkm(65.00)['code']);
        $this->assertSame('C', $calculator->qualityForIkm(76.60)['code']);
        $this->assertSame('B', $calculator->qualityForIkm(76.61)['code']);
        $this->assertSame('B', $calculator->qualityForIkm(88.30)['code']);
        $this->assertSame('A', $calculator->qualityForIkm(88.31)['code']);
        $this->assertSame('A', $calculator->qualityForIkm(100.00)['code']);
    }
}
