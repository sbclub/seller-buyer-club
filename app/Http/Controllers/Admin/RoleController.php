<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoleStoreRequest;
use App\Http\Requests\Admin\RoleUpdateRequest;
use App\Services\Admin\RoleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct(private readonly RoleService $service) {}

    public function index(): View
    {
        return view('admin.roles.index', ['roles' => $this->service->paginate()]);
    }

    public function create(): View
    {
        return view('admin.roles.form', ['role' => new Role, 'permissions' => $this->groupedPermissions()]);
    }

    public function store(RoleStoreRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('admin.roles.index')->with('status', 'Role created.');
    }

    public function show(Role $role): RedirectResponse
    {
        return redirect()->route('admin.roles.edit', $role);
    }

    public function edit(Role $role): View
    {
        return view('admin.roles.form', ['role' => $role->load('permissions'), 'permissions' => $this->groupedPermissions()]);
    }

    public function update(RoleUpdateRequest $request, Role $role): RedirectResponse
    {
        $this->service->update($role, $request->validated());

        return redirect()->route('admin.roles.index')->with('status', 'Role updated.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        $this->service->delete($role);

        return redirect()->route('admin.roles.index')->with('status', 'Role deleted.');
    }

    private function groupedPermissions(): array
    {
        return Permission::orderBy('name')->get()->groupBy(fn (Permission $permission) => str($permission->name)->before('.')->toString())->all();
    }
}
