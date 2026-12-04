<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    public function index()
    {
        $groups = Permission::orderBy('name')->pluck('name')
            ->groupBy(fn ($name) => Str::before($name, '.'))
            ->mapWithKeys(fn ($items, $group) => [Str::headline($group) => $items]);

        return view('admin.settings.roles', [
            'groups' => $groups,
            'stats' => [
                'roles' => Role::count(),
                'permissions' => Permission::count(),
                'unassigned' => Role::doesntHave('users')->count(),
            ],
        ]);
    }

    public function data()
    {
        $query = Role::query()->withCount(['permissions', 'users']);

        return DataTables::eloquent($query)
            ->addColumn('permissions', function (Role $role) {
                if ($role->permissions->isEmpty()) {
                    return '<span class="tag tag-empty">No permissions</span>';
                }

                $names = $role->permissions->pluck('name');
                $html = $names->take(3)
                    ->map(fn ($name) => '<span class="tag tag-perm">'.e($name).'</span>')
                    ->implode('');

                if ($names->count() > 3) {
                    $html .= '<span class="tag tag-more">+'.($names->count() - 3).'</span>';
                }

                return $html;
            })
            ->addColumn('users_count', fn (Role $role) => '<span class="count-pill">'.$role->users_count.'</span>')
            ->addColumn('action', fn (Role $role) => $this->actions($role))
            ->rawColumns(['permissions', 'users_count', 'action'])
            ->toJson();
    }

    public function edit(Role $role)
    {
        if ($role->name === 'Super Admin') {
            return response()->json(['message' => 'The Super Admin role cannot be edited.'], 422);
        }

        return response()->json([
            'id' => $role->id,
            'name' => $role->name,
            'permissions' => $role->permissions->pluck('name'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateRole($request);

        $role = Role::create(['name' => $data['name'], 'guard_name' => 'web']);
        $role->syncPermissions($data['permissions'] ?? []);

        return response()->json(['message' => 'Role created successfully.']);
    }

    public function update(Request $request, Role $role)
    {
        if ($role->name === 'Super Admin') {
            return response()->json(['message' => 'The Super Admin role cannot be edited.'], 422);
        }

        $data = $this->validateRole($request, $role);

        $role->name = $data['name'];
        $role->save();
        $role->syncPermissions($data['permissions'] ?? []);

        return response()->json(['message' => 'Role updated successfully.']);
    }

    public function destroy(Role $role)
    {
        if ($role->name === 'Super Admin') {
            return response()->json(['message' => 'The Super Admin role cannot be deleted.'], 422);
        }

        if ($role->users()->count() > 0) {
            return response()->json(['message' => 'Reassign this role\'s users before deleting it.'], 422);
        }

        $role->syncPermissions([]);
        $role->delete();

        return response()->json(['message' => 'Role deleted.']);
    }

    protected function validateRole(Request $request, ?Role $role = null): array
    {
        return $request->validate([
            'name' => [
                'required', 'string', 'max:80',
                Rule::unique('roles', 'name')->ignore($role?->id),
            ],
            'permissions' => ['array'],
            'permissions.*' => ['string', Rule::exists('permissions', 'name')],
        ]);
    }

    protected function actions(Role $role): string
    {
        if ($role->name === 'Super Admin') {
            return '<div class="row-actions"><span class="lock-chip" title="The Super Admin role is protected">'
                .'<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>'
                .'Protected</span></div>';
        }

        return '<div class="row-actions">'
            .'<button type="button" class="row-act act-edit" data-id="'.$role->id.'" title="Edit role" aria-label="Edit role">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>'
            .'</button>'
            .'<button type="button" class="row-act act-del" data-id="'.$role->id.'" data-name="'.e($role->name).'" title="Delete role" aria-label="Delete role">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>'
            .'</button>'
            .'</div>';
    }
}
