<?php

namespace Tests\Unit;

use App\Services\WorkingDayCalendar;
use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class WorkingDayCalendarTest extends TestCase
{
    public function test_it_skips_weekends_when_adding_working_days(): void
    {
        $calendar = new WorkingDayCalendar();

        $dueDate = $calendar->addWorkingDays(Carbon::parse('2026-11-06 10:30:00'), 1);

        $this->assertSame('2026-11-09 10:30:00', $dueDate->toDateTimeString());
    }

    public function test_it_skips_configured_holidays(): void
    {
        Config::set('sla.holidays', ['2026-11-09']);

        $calendar = new WorkingDayCalendar();
        $dueDate = $calendar->addWorkingDays(Carbon::parse('2026-11-06'), 1);

        $this->assertSame('2026-11-10', $dueDate->toDateString());
    }

    public function test_it_counts_working_days_in_both_directions(): void
    {
        $calendar = new WorkingDayCalendar();

        $this->assertSame(
            1,
            $calendar->remainingWorkingDays(Carbon::parse('2026-11-06'), Carbon::parse('2026-11-09'))
        );
        $this->assertSame(
            -1,
            $calendar->remainingWorkingDays(Carbon::parse('2026-11-09'), Carbon::parse('2026-11-06'))
        );
    }
}
