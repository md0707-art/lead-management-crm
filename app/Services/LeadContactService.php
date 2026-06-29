<?php

namespace App\Services;

use App\Repositories\Interfaces\LeadContactRepositoryInterface;

class LeadContactService
{
    protected $repo;

    public function __construct(LeadContactRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getAllContacts($perPage = 10, $search = [])
    {
        return $this->repo->getAll($perPage, $search);
    }

    public function getContact($id)
    {
        return $this->repo->find($id);
    }

    public function createContact(array $data)
    {
        return $this->repo->create($data);
    }

    public function updateContact($id, array $data)
    {
        return $this->repo->update($id, $data);
    }

    public function deleteContact($id)
    {
        return $this->repo->delete($id);
    }

    public function getContactsByLead($leadId, $search = [])
    {
        return $this->repo->getContactsByLead($leadId, $search);
    }

    public function getPrimaryContact($leadId)
    {
        return $this->repo->getPrimaryContact($leadId);
    }
}