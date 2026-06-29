<?php

namespace App\Services;

use App\Repositories\Interfaces\EnquiryRepositoryInterface;

class EnquiryService
{
    protected $enquiryRepo;
    public function __construct(EnquiryRepositoryInterface $enquiryRepo) {
        $this->enquiryRepo = $enquiryRepo;
    }

    public function getAll() {
        return $this->enquiryRepo->all();
    }

    public function store(array $data) {
        return $this->enquiryRepo->create($data);
    }

    public function update(array $data,$id) {
        return $this->enquiryRepo->update($id, $data);
    }

    public function delete($id) {
        return $this->enquiryRepo->delete($id);
    }

    public function getById($id) {
        return $this->enquiryRepo->find($id);
    }
//End
}
