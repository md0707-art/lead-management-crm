<?php
// app/Services/LeadService.php

namespace App\Services;

use App\Repositories\Interfaces\LeadRepositoryInterface;

class LeadService
{
    protected $repo;
    protected $leadPartyService;

    public function __construct(
        LeadRepositoryInterface $repo,
        LeadPartyService $leadPartyService
    ) {
        $this->repo = $repo;
        $this->leadPartyService = $leadPartyService;
    }

    public function getAllLeads($perPage = 10, $search = [])
    {
        return $this->repo->getAll($perPage, $search);
    }

    public function createLead(array $data)
    {
        return $this->leadPartyService->handleLeadWithParty($data);
    }

    public function getLead($id)
    {
        return $this->repo->find($id)->load('party');
    }

    public function updateLead($id, array $data)
    {
        return $this->leadPartyService->updateLeadWithParty($id, $data);
    }

    public function deleteLead($id)
    {
        return $this->repo->delete($id);
    }
}