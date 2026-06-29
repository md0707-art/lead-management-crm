<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuItemRequest;
use App\Http\Requests\UpdateMenuItemRequest;
use App\Services\MenuService;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
      public function __construct(protected MenuService $menuService) {}

    public function index()
    {
        $menus = $this->menuService->list();
        return view('backend.Menulist.list', compact('menus'));
    }

    public function create()
    {
        return view('backend.Menulist.add');
    }

    public function store(StoreMenuItemRequest $request)
    {
        $this->menuService->store($request->validated());
        return redirect()->route('menulists.index');
    }

    public function edit($id)
    {
        $menu = $this->menuService->find($id);
        return view('backend.Menulist.add', compact('menu'));
    }

    public function update(UpdateMenuItemRequest $request, $id)
    {
        $this->menuService->update($id, $request->validated());
        return redirect()->route('menulists.index');
    }

    public function destroy($id)
    {
        $this->menuService->delete($id);
        return redirect()->route('menulists.index');
    }

}
