<?php

namespace App\Repositories\Implementations;

use App\Models\MenuItem;
use App\Repositories\Interfaces\MenuItemRepositoryInterface;

class MenuItemRepository implements MenuItemRepositoryInterface
{
    public function all()
    {
        return MenuItem::all();
    }

    public function find($id)
    {
        return MenuItem::findOrFail($id);
    }

    public function create(array $data)
    {
        return MenuItem::create($data);
    }

    public function update($id, array $data)
    {
        $menu = $this->find($id);
        $menu->update($data);
        return $menu;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }
}
