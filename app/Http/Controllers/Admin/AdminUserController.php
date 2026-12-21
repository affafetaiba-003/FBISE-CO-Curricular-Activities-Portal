<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Super Admin only: manage FBISE administrator accounts. */
class AdminUserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', ['users' => User::admins()->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.users.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'username' => ['required', 'alpha_dash', 'min:4', 'unique:users,username'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN])],
        ]);
        $user = User::create($data + ['password' => Str::password(16), 'is_active' => true]);
        Password::sendResetLink(['email' => $user->email]);
        Audit::log('admin_created', "Created administrator {$user->email}", $user);

        return redirect()->route('admin.users.index')->with('success', 'Administrator created. A password setup link has been emailed.');
    }

    public function toggle(User $user)
    {
        abort_unless($user->isAdmin(), 404);
        abort_if($user->id === auth()->id(), 422, 'You cannot deactivate your own account.');
        $user->update(['is_active' => ! $user->is_active]);
        $state = $user->is_active ? 'reactivated' : 'deactivated';
        Audit::log('admin_'.$state, ucfirst($state)." administrator {$user->email}", $user);

        return back()->with('success', "Administrator {$state}.");
    }
}
