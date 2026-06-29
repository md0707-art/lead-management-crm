<?php

namespace App\Repositories\Interfaces;

interface LeadSourceRepositoryInterface
{
    public function getAll($perPage = 10, $search = []);
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getActiveSources();
}