<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlyPayroll extends Model
{
    use HasFactory;

    protected $fillable = [
        'year',
        'month',
        'is_paid',
        'amount_received',
    ];

    protected $casts = [
        'is_paid' => 'boolean',
        'amount_received' => 'decimal:2',
    ];
}