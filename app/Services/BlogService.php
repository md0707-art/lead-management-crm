<?php

namespace App\Services;

use App\Repositories\Interfaces\BlogRepositoryInterface;

class BlogService
{
    protected $blogRepo;
    public function __construct(BlogRepositoryInterface $blogRepo) {
        $this->blogRepo = $blogRepo;
    }

    public function getAll() {
        return $this->blogRepo->all();
    }

    public function store(array $data) {
        return $this->blogRepo->create($data);
    }

    public function update(array $data,$id) {
        return $this->blogRepo->update($id, $data);
    }

    public function delete($id) {
        return $this->blogRepo->delete($id);
    }

    public function getById($id) {
        return $this->blogRepo->find($id);
    }

    public function getBlogCategory() {
        return $this->blogRepo->getBlogCategory();
    }

//End
}
