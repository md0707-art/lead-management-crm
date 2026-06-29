<?php
namespace App\Services;
use App\Repositories\Interfaces\LeadRepositoryInterface;
use App\Repositories\Interfaces\LeadStatusRepositoryInterface;
class LeadStatusService
{
    protected $repo;

    public function __construct(LeadStatusRepositoryInterface $repo)
    {
        $this->repo=$repo;
    }

    public function getAllLeadStatuses($perPage=10)
    {
        return $this->repo->getAll($perPage);
    }

    public function getLeadStatus($id)
    {
        return $this->repo->find($id);
    }

    public function createLeadStatus(array $data)
    {
        return $this->repo->create($data);
    }

    public function updateLeadStatus($id, array $data)
    {
        return $this->repo->update($id,$data);
    }

    public function deleteLeadStatus($id)
    {
        return $this->repo->delete($id);
    }

    public function getDefaultStatuses()
    {
        return $this->repo->getDefaultStatuses();
    }
}