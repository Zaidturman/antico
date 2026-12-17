<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkDay extends Model
{
    protected $fillable = [
        'date',
        'mode',
        'm_start',
        'm_end',
        'e_start',
        'e_end',
    ];

    protected $casts = [
        'date' => 'date:Y-m-d',
    ];

    /**
     * Total worked hours for this day, as a float.
     */
    public function totalHours(): float
    {
        if ($this->mode === 'off' || ! $this->mode) {
            return 0.0;
        }

        $total = 0.0;

        if (in_array($this->mode, ['morning', 'both']) && $this->m_start && $this->m_end) {
            $total += $this->diffInHours($this->m_start, $this->m_end);
        }

        if (in_array($this->mode, ['evening', 'both']) && $this->e_start && $this->e_end) {
            $total += $this->diffInHours($this->e_start, $this->e_end);
        }

        return round($total, 2);
    }

    private function diffInHours($start, $end): float
    {
        $start = \Carbon\Carbon::parse($start);
        $end = \Carbon\Carbon::parse($end);

        if ($end->lessThan($start)) {
            $end->addDay();
        }

        return $start->floatDiffInHours($end);
    }
}
