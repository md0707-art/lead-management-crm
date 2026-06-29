<?php

namespace App\Services;

use App\Repositories\Interfaces\LeadActivityRepositoryInterface;
use App\Models\Lead;

class LeadActivityService
{
    protected $repo;

    public function __construct(LeadActivityRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getAllActivities($perPage = 10, $search = [])
    {
        return $this->repo->getAll($perPage, $search);
    }

    public function getActivity($id)
    {
        return $this->repo->find($id);
    }

    public function createActivity(array $data)
    {
        return $this->repo->create($data);
    }

    public function updateActivity($id, array $data)
    {
        return $this->repo->update($id, $data);
    }

    public function deleteActivity($id)
    {
        return $this->repo->delete($id);
    }

    public function getActivitiesByLead($leadId)
    {
        return $this->repo->getActivitiesByLead($leadId);
    }

    public function getUpcomingFollowups()
    {
        return $this->repo->getUpcomingFollowups();
    }


    public function getAllLeads()
    {
        return Lead::all(); 
    }
}