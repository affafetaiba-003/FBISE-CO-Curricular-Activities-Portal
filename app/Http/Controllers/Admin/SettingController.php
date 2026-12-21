<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Audit;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', [
            'cutoff' => Setting::get('eligibility_cutoff_date'),
            'welcome' => Setting::get('home_welcome'),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'eligibility_cutoff_date' => ['nullable', 'date'],
            'home_welcome' => ['nullable', 'string', 'max:3000'],
        ]);
        foreach ($data as $key => $value) {
            Setting::put($key, $value);
        }
        Audit::log('settings_updated', 'Updated portal settings', null, $data);

        return back()->with('success', 'Settings saved.');
    }
}
