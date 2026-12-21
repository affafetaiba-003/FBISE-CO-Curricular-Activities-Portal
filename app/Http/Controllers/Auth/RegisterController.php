<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Institute;
use App\Models\User;
use App\Support\Audit;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255',
                Rule::unique('institutes')->where(fn ($q) => $q->where('region', $request->input('region'))->whereNull('deleted_at'))],
            'region' => ['required', Rule::in(config('portal.regions'))],
            'type' => ['required', Rule::in(array_keys(config('portal.institute_types')))],
            'category' => ['required', Rule::in(array_keys(config('portal.institute_categories')))],
            'address' => ['required', 'string', 'max:255'],
            'focal_person' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'username' => ['required', 'alpha_dash', 'min:4', 'max:50', 'unique:users,username'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'name.unique' => 'An institute with this name is already registered in this region.',
        ]);

        $institute = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['focal_person'],
                'username' => $data['username'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'role' => User::ROLE_INSTITUTE,
                'is_active' => true,
            ]);

            return Institute::create([
                'user_id' => $user->id,
                'status' => 'pending',
            ] + collect($data)->only(['name', 'region', 'type', 'category', 'address', 'focal_person', 'phone', 'email'])->all());
        });

        Audit::log('institute_registered', "New institute registration: {$institute->name}", $institute);
        Notify::admins('New institute registration', "{$institute->name} ({$institute->region}) has registered and is awaiting verification.",
            route('admin.institutes.show', $institute));

        return redirect()->route('login')->with('success',
            'Registration submitted. FBISE will verify your institute and notify you by email. You can sign in once it is approved.');
    }
}
