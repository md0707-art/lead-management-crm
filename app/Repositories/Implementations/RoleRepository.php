<?php
// app/Repositories/RoleRepository.php

namespace App\Repositories\Implementations;

use App\Models\Role;
use App\Repositories\Interfaces\RoleRepositoryInterface as InterfacesRoleRepositoryInterface;
use App\Repositories\RoleRepositoryInterface;

class RoleRepository implements InterfacesRoleRepositoryInterface
{
    public function all()
    {
        return Role::all();
    }

    public function find($id)
    {
        return Role::findOrFail($id);
    }

    public function create(array $data)
    {
        return Role::create($data);
    }

    public function update($id, array $data)
    {
        $role = $this->find($id);
        $role->update($data);
        return $role;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }
}
