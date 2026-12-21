<?php

namespace App\Http\Controllers\Institute;

use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('institute.profile', ['institute' => $this->institute()]);
    }

    public function update(Request $request)
    {
        $institute = $this->institute();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255',
                Rule::unique('institutes')->where(fn ($q) => $q->where('region', $request->input('region'))->whereNull('deleted_at'))->ignore($institute->id)],
            'region' => ['required', Rule::in(config('portal.regions'))],
            'type' => ['required', Rule::in(array_keys(config('portal.institute_types')))],
            'category' => ['required', Rule::in(array_keys(config('portal.institute_categories')))],
            'address' => ['required', 'string', 'max:255'],
            'focal_person' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
        ]);
        $institute->update($data);
        Audit::log('institute_profile_updated', "{$institute->name} updated its profile", $institute);

        return back()->with('success', 'Institute profile saved.');
    }
}
