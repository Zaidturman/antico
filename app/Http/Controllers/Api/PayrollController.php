<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MonthlyPayroll;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    // جلب بيانات الدفع لشهر معين
    public function show($year, $month)
    {
        $record = MonthlyPayroll::where('year', $year)
            ->where('month', $month)
            ->first();

        if (!$record) {
            return response()->json([
                'year' => (int) $year,
                'month' => (int) $month,
                'is_paid' => false,
                'amount_received' => null,
            ]);
        }

        return response()->json($record);
    }

    // تحديث أو إنشاء بيانات الدفع
    public function update(Request $request, $year, $month)
    {
        $validated = $request->validate([
            'is_paid' => 'sometimes|boolean',
            'amount_received' => 'nullable|numeric|min:0',
        ]);

        $record = MonthlyPayroll::updateOrCreate(
            [
                'year' => $year,
                'month' => $month,
            ],
            [
                'is_paid' => $validated['is_paid'] ?? false,
                'amount_received' => $validated['amount_received'] ?? null,
            ]
        );

        return response()->json($record);
    }
}