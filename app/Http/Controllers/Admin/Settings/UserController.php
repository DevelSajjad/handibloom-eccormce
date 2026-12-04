<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        $roles = Role::orderBy('name')->get();
        $stats = [
            'users' => User::count(),
            'roles' => Role::count(),
            'admins' => User::role('Super Admin')->count(),
        ];

        return view('admin.settings.users', compact('roles', 'stats'));
    }

    public function data()
    {
        $query = User::query()->with('roles');

        return DataTables::eloquent($query)
            ->addColumn('roles', function (User $user) {
                if ($user->roles->isEmpty()) {
                    return '<span class="tag tag-empty">No role</span>';
                }

                return $user->roles
                    ->map(fn ($role) => '<span class="tag tag-role">'.e($role->name).'</span>')
                    ->implode('');
            })
            ->editColumn('created_at', fn (User $user) => optional($user->created_at)->format('M d, Y'))
            ->addColumn('action', fn (User $user) => $this->actions($user))
            ->rawColumns(['roles', 'action'])
            ->toJson();
    }

    public function edit(User $user)
    {
        if ($user->hasRole('Super Admin')) {
            return response()->json(['message' => 'Super Admin accounts cannot be edited.'], 422);
        }

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->roles->pluck('name'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateUser($request);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $user->syncRoles($data['roles'] ?? []);

        return response()->json(['message' => 'User created successfully.']);
    }

    public function update(Request $request, User $user)
    {
        if ($user->hasRole('Super Admin')) {
            return response()->json(['message' => 'Super Admin accounts cannot be edited.'], 422);
        }

        $data = $this->validateUser($request, $user);

        $user->name = $data['name'];
        $user->email = $data['email'];

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();
        $user->syncRoles($data['roles'] ?? []);

        return response()->json(['message' => 'User updated successfully.']);
    }

    public function destroy(User $user)
    {
        if ($user->hasRole('Super Admin')) {
            return response()->json(['message' => 'Super Admin accounts cannot be deleted.'], 422);
        }

        if (auth()->id() === $user->id) {
            return response()->json(['message' => 'You cannot delete your own account.'], 422);
        }

        $user->syncRoles([]);
        $user->delete();

        return response()->json(['message' => 'User deleted.']);
    }

    protected function validateUser(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required', 'email', 'max:180',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8'],
            'roles' => ['array'],
            'roles.*' => ['string', Rule::exists('roles', 'name')],
        ]);
    }

    protected function actions(User $user): string
    {
        if ($user->hasRole('Super Admin')) {
            return '<div class="row-actions"><span class="lock-chip" title="Super Admin accounts are protected">'
                .'<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>'
                .'Protected</span></div>';
        }

        return '<div class="row-actions">'
            .'<button type="button" class="row-act act-edit" data-id="'.$user->id.'" title="Edit user" aria-label="Edit user">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>'
            .'</button>'
            .'<button type="button" class="row-act act-del" data-id="'.$user->id.'" data-name="'.e($user->name).'" title="Delete user" aria-label="Delete user">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>'
            .'</button>'
            .'</div>';
    }
}
