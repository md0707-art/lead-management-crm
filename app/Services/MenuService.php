<?php
namespace App\Services;

use App\Repositories\Interfaces\MenuItemRepositoryInterface;

class MenuService
{
    public function __construct(protected MenuItemRepositoryInterface $menuRepo) {}

    public function list()
    {
        return $this->menuRepo->all();
    }

    public function store(array $data)
    {
        return $this->menuRepo->create($data);
    }

    public function update($id, array $data)
    {
        return $this->menuRepo->update($id, $data);
    }

    public function delete($id)
    {
        return $this->menuRepo->delete($id);
    }

    public function find($id)
    {
        return $this->menuRepo->find($id);
    }
}
