<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\WorkDay;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WorkDayController extends Controller
{
    /**
     * Return every saved day for a given month, keyed by date (Y-m-d),
     * plus the month summary (hours / salary / work days / off days).
     * GET /api/work-days?year=2026&month=8
     */
    public function month(Request $request)
    {
        $year = (int) $request->query('year', now()->year);
        $month = (int) $request->query('month', now()->month);

        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $days = WorkDay::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn($d) => $d->date->format('Y-m-d'));

        $wage = (float) Setting::get('hourly_wage', 0);

        $totalHours = 0;
        $workDays = 0;
        $offDays = 0;
        $daysInMonth = $start->daysInMonth;

        $entries = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $date = $start->copy()->day($d)->toDateString();
            $entry = $days->get($date);
            $hours = $entry ? $entry->totalHours() : 0;
            $isOff = ! $entry || $entry->mode === 'off';

            $isOff ? $offDays++ : $workDays++;
            $totalHours += $hours;

           $entries[$date] = [
    'date' => $date,
    'mode' => $entry?->mode ?? 'off',   // أمان: لو مفيش سجل، خليها off
    'm_start' => $entry?->m_start ? substr($entry->m_start, 0, 5) : null,
    'm_end' => $entry?->m_end ? substr($entry->m_end, 0, 5) : null,
    'e_start' => $entry?->e_start ? substr($entry->e_start, 0, 5) : null,
    'e_end' => $entry?->e_end ? substr($entry->e_end, 0, 5) : null,
    'hours' => $hours,
];
        }

        return response()->json([
            'days' => $entries,
            'summary' => [
                'total_hours' => round($totalHours, 2),
                'total_salary' => round($totalHours * $wage, 2),
                'work_days' => $workDays,
                'off_days' => $offDays,
                'hourly_wage' => $wage,
            ],
        ]);
    }

    /**
     * Create or update a single day's entry.
     * PUT /api/work-days/{date}
     */
    public function upsert(Request $request, string $date)
    {
        $validated = $request->validate([
            'mode' => 'required|in:off,morning,evening,both',
            'm_start' => 'nullable|date_format:H:i',
            'm_end' => 'nullable|date_format:H:i',
            'e_start' => 'nullable|date_format:H:i',
            'e_end' => 'nullable|date_format:H:i',
        ]);

        $day = WorkDay::updateOrCreate(
            ['date' => $date],
            $validated
        );

        return response()->json([
            'date' => $day->date->format('Y-m-d'),
            'mode' => $day->mode,
            'hours' => $day->totalHours(),
        ]);
    }
}
