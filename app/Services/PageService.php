<?php

namespace App\Services;

use App\Repositories\Interfaces\PageRepositoryInterface;

class PageService
{
    protected $pageRepo;
    public function __construct(PageRepositoryInterface $pageRepo) {
        $this->pageRepo = $pageRepo;
    }
    public function getAll() {
        return $this->pageRepo->all();
    }

    public function store(array $data) {
        return $this->pageRepo->create($data);
    }

    public function update(array $data,$id) {
        return $this->pageRepo->update($id, $data);
    }

    public function delete($id) {
        return $this->pageRepo->delete($id);
    }

    public function getById($id) {
        return $this->pageRepo->find($id);
    }
//End
}
