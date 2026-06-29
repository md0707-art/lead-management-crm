<?php

namespace App\Services;

use App\Repositories\Interfaces\LeadAssignmentRepositoryInterface;

class LeadAssignmentService
{
    protected $repo;

    public function __construct(LeadAssignmentRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getAllAssignments($perPage = 10, $search = [])
    {
        return $this->repo->getAll($perPage, $search);
    }

    public function getAssignment($id)
    {
        return $this->repo->find($id);
    }

    public function createAssignment(array $data)
    {
        return $this->repo->create($data);
    }

    public function updateAssignment($id, array $data)
    {
        return $this->repo->update($id, $data);
    }

    public function deleteAssignment($id)
    {
        return $this->repo->delete($id);
    }

    public function getAssignmentsByLead($leadId, $search = [])
    {
        return $this->repo->getAssignmentsByLead($leadId, $search);
    }

    public function getAssignmentsByUser($userId, $search = [])
    {
        return $this->repo->getAssignmentsByUser($userId, $search);
    }

    public function getRecentAssignments($limit = 10)
    {
        return $this->repo->getRecentAssignments($limit);
    }
}