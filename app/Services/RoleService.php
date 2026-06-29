<?php
// app/Services
// app/Services/RoleService.php

namespace App\Services;

use App\Repositories\Interfaces\RoleRepositoryInterface as InterfacesRoleRepositoryInterface;
use App\Repositories\RoleRepositoryInterface;

class RoleService
{
    public function __construct(protected InterfacesRoleRepositoryInterface $roleRepo) {}

    public function list()
    {
        return $this->roleRepo->all();
    }

    public function store(array $data)
    {
        return $this->roleRepo->create($data);
    }

    public function update($id, array $data)
    {
        return $this->roleRepo->update($id, $data);
    }

    public function delete($id)
    {
        return $this->roleRepo->delete($id);
    }

    public function find($id)
    {
        return $this->roleRepo->find($id);
    }
}
