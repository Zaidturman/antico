<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function show()
    {
        return response()->json([
            'hourly_wage' => (float) Setting::get('hourly_wage', 0),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'hourly_wage' => 'required|numeric|min:0',
        ]);

        Setting::set('hourly_wage', $validated['hourly_wage']);

        return response()->json(['hourly_wage' => (float) $validated['hourly_wage']]);
    }
}
