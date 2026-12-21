<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institute;
use App\Models\User;
use App\Services\SpreadsheetService;
use App\Support\Audit;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class InstituteController extends Controller
{
    public function index(Request $request)
    {
        $institutes = $this->filtered($request)->with('user')->orderBy('name')->paginate(20)->withQueryString();

        return view('admin.institutes.index', ['institutes' => $institutes]);
    }

    protected function filtered(Request $request)
    {
        return Institute::query()
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%{$v}%")
                ->orWhere('code', 'like', "%{$v}%")->orWhere('email', 'like', "%{$v}%")->orWhere('focal_person', 'like', "%{$v}%")))
            ->when($request->region, fn ($q, $v) => $q->where('region', $v))
            ->when($request->type, fn ($q, $v) => $q->where('type', $v))
            ->when($request->category, fn ($q, $v) => $q->where('category', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v));
    }

    public function create()
    {
        return view('admin.institutes.form', ['institute' => new Institute()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $institute = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['focal_person'],
                'username' => $data['username'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => Str::password(16),
                'role' => User::ROLE_INSTITUTE,
            ]);

            return Institute::create(collect($data)->except('username')->all() + [
                'user_id' => $user->id,
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => auth()->id(),
            ]);
        });

        Password::sendResetLink(['email' => $institute->user->email]);
        Audit::log('institute_created', "Created institute {$institute->name}", $institute);

        return redirect()->route('admin.institutes.show', $institute)
            ->with('success', 'Institute account created. A link to set the password has been emailed to '.$institute->user->email.'.');
    }

    public function show(Institute $institute)
    {
        $institute->load(['user', 'players' => fn ($q) => $q->orderBy('name'), 'teams.game', 'teams.players']);

        return view('admin.institutes.show', [
            'institute' => $institute,
            'replies' => $institute->replies()->with('invitation.game')->latest()->get(),
        ]);
    }

    public function edit(Institute $institute)
    {
        return view('admin.institutes.form', ['institute' => $institute->load('user')]);
    }

    public function update(Request $request, Institute $institute)
    {
        $data = $this->validated($request, $institute);
        $before = $institute->only(array_keys($data));
        $institute->update(collect($data)->except('username')->all());
        $institute->user?->update(['email' => $data['email'], 'phone' => $data['phone'], 'name' => $data['focal_person'], 'username' => $data['username']]);
        Audit::log('institute_updated', "Updated institute {$institute->name}", $institute, ['before' => $before]);

        return redirect()->route('admin.institutes.show', $institute)->with('success', 'Institute details updated.');
    }

    public function approve(Institute $institute)
    {
        $institute->update(['status' => 'approved', 'approved_at' => now(), 'approved_by' => auth()->id(), 'rejection_reason' => null]);
        $institute->user?->update(['is_active' => true]);
        Audit::log('institute_approved', "Approved registration of {$institute->name}", $institute);
        Notify::institute($institute, 'Registration approved',
            'Your institute has been verified by FBISE. You can now sign in to the Sports Management Portal.', route('login'));

        return back()->with('success', "{$institute->name} has been approved.");
    }

    public function reject(Request $request, Institute $institute)
    {
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:1000']]);
        $institute->update(['status' => 'rejected', 'rejection_reason' => $data['rejection_reason']]);
        Audit::log('institute_rejected', "Rejected registration of {$institute->name}", $institute, $data);
        Notify::institute($institute, 'Registration not approved', 'Reason: '.$data['rejection_reason']);

        return back()->with('success', "{$institute->name} has been rejected.");
    }

    public function toggle(Institute $institute)
    {
        $user = $institute->user;
        abort_unless($user, 404);
        $user->update(['is_active' => ! $user->is_active]);
        $action = $user->is_active ? 'activated' : 'deactivated';
        Audit::log('institute_'.$action, ucfirst($action)." institute {$institute->name}", $institute);

        return back()->with('success', "Institute account {$action}.");
    }

    public function sendLoginLink(Institute $institute)
    {
        abort_unless($institute->user, 404);
        Password::sendResetLink(['email' => $institute->user->email]);
        Audit::log('institute_password_reset', "Sent login/password link to {$institute->name}", $institute);

        return back()->with('success', 'A password set/reset link has been emailed to '.$institute->user->email.'.');
    }

    public function importForm()
    {
        return view('admin.institutes.import');
    }

    public function import(Request $request, SpreadsheetService $sheets)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120']]);
        $rows = $sheets->readAssoc($request->file('file')->getRealPath());

        $created = 0;
        $skipped = [];
        foreach ($rows as $i => $row) {
            $line = $i + 2;
            $row = array_map(fn ($v) => is_string($v) ? trim($v) : $v, $row);
            $type = strtolower((string) ($row['type'] ?? ''));
            $category = strtolower((string) ($row['category'] ?? ''));
            $category = in_array($category, ['co-educational', 'coeducational', 'co-ed'], true) ? 'coed' : $category;

            if (empty($row['name']) || empty($row['email']) || ! in_array($row['region'] ?? '', config('portal.regions'), true)
                || ! array_key_exists($type, config('portal.institute_types')) || ! array_key_exists($category, config('portal.institute_categories'))) {
                $skipped[] = "Row {$line}: missing or invalid name, email, region, type or category.";
                continue;
            }
            if (User::where('email', $row['email'])->exists() || Institute::where('name', $row['name'])->where('region', $row['region'])->exists()) {
                $skipped[] = "Row {$line}: {$row['name']} already exists.";
                continue;
            }

            DB::transaction(function () use ($row, $type, $category) {
                $user = User::create([
                    'name' => $row['focal_person'] ?? $row['name'],
                    'username' => Str::slug(Str::before($row['email'], '@')).'-'.Str::lower(Str::random(4)),
                    'email' => $row['email'],
                    'phone' => $row['phone'] ?? null,
                    'password' => Str::password(16),
                    'role' => User::ROLE_INSTITUTE,
                ]);
                Institute::create([
                    'user_id' => $user->id, 'name' => $row['name'], 'code' => $row['code'] ?? null,
                    'region' => $row['region'], 'type' => $type, 'category' => $category,
                    'address' => $row['address'] ?? null, 'focal_person' => $row['focal_person'] ?? null,
                    'phone' => $row['phone'] ?? null, 'email' => $row['email'],
                    'status' => 'approved', 'approved_at' => now(), 'approved_by' => auth()->id(),
                ]);
            });
            $created++;
        }

        Audit::log('institutes_imported', "Imported {$created} institute(s) from spreadsheet");

        return redirect()->route('admin.institutes.index')
            ->with('success', "{$created} institute(s) imported. Use \"Send login link\" on each institute to email their password link.")
            ->with('import_errors', $skipped);
    }

    public function template(SpreadsheetService $sheets)
    {
        return $sheets->download('institute-import-template.xlsx',
            ['name', 'code', 'region', 'type', 'category', 'address', 'focal_person', 'phone', 'email'],
            [['Example Model School (Demo)', 'DEMO-001', 'Islamabad Urban', 'school', 'boys', 'Sector G-10, Islamabad', 'Mr. Example', '0300-0000000', 'school@example.com']],
            'Institutes');
    }

    public function export(Request $request, SpreadsheetService $sheets)
    {
        $rows = $this->filtered($request)->with('user')->orderBy('name')->get()->map(fn ($i) => [
            $i->name, $i->code, $i->region, $i->typeLabel(), $i->categoryLabel(), $i->focal_person, $i->phone, $i->email,
            ucfirst($i->status), $i->user?->is_active ? 'Active' : 'Inactive',
        ])->all();

        return $sheets->download('institutes.xlsx',
            ['Institute', 'Code', 'Region', 'Type', 'Category', 'Focal Person', 'Phone', 'Email', 'Status', 'Account'], $rows, 'Institutes');
    }

    protected function validated(Request $request, ?Institute $institute = null): array
    {
        $userId = $institute?->user_id;

        return $request->validate([
            'name' => ['required', 'string', 'max:255',
                Rule::unique('institutes')->where(fn ($q) => $q->where('region', $request->input('region'))->whereNull('deleted_at'))->ignore($institute?->id)],
            'code' => ['nullable', 'string', 'max:30', Rule::unique('institutes')->ignore($institute?->id)],
            'region' => ['required', Rule::in(config('portal.regions'))],
            'type' => ['required', Rule::in(array_keys(config('portal.institute_types')))],
            'category' => ['required', Rule::in(array_keys(config('portal.institute_categories')))],
            'address' => ['required', 'string', 'max:255'],
            'focal_person' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
            'username' => ['required', 'alpha_dash', 'min:4', 'max:50', Rule::unique('users', 'username')->ignore($userId)],
        ], ['name.unique' => 'An institute with this name already exists in this region.']);
    }
}
