<?php

namespace App\Services; 

use App\Repositories\Interfaces\LeadSourceRepositoryInterface;

class LeadSourceService
{
    protected $repo;

    public function __construct(LeadSourceRepositoryInterface $repo)
    {
        $this->repo = $repo;  
    }

    public function getAllLeadSources($perPage = 10,$search=[])
    {
        return $this->repo->getAll($perPage,$search);
    }

    public function getLeadSource($id)
    {
        return $this->repo->find($id);
    }

    public function createLeadSource(array $data)
    {
        return $this->repo->create($data);
    }

    public function updateLeadSource($id, array $data)  
    {
        return $this->repo->update($id, $data);
    }

    public function deleteLeadSource($id)
    {
        return $this->repo->delete($id);
    }

    public function getActiveSources() 
    {
        return $this->repo->getActiveSources();
    }
}