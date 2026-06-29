<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Services\RoleService;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    
    public function __construct(protected RoleService $roleService) {}

    public function index()
    {
        $roles = $this->roleService->list();
        return view('backend.role.role_list', compact('roles'));
    }

    public function create()
    {
        return view('backend.role.role_add');
    }

    public function store(StoreRoleRequest $request)
    {
        $this->roleService->store($request->validated());
        return redirect()->route('roles.index')->with('success', 'Role created');
    }

    public function edit($id)
    {
        $role = $this->roleService->find($id);
        return view('backend.role.role_add', compact('role'));
    }

    public function update(UpdateRoleRequest $request, $id)
    {
        $this->roleService->update($id, $request->validated());
        return redirect()->route('roles.index')->with('success', 'Role updated');
    }

    public function destroy($id)
    {
        $this->roleService->delete($id);
        return redirect()->route('roles.index')->with('success', 'role deleted');
    }

}
