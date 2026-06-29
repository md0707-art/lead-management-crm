<?php

namespace App\Services;

use App\Repositories\Interfaces\LeadNoteRepositoryInterface;

class LeadNoteService
{
    protected $repo;

    public function __construct(LeadNoteRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getAllNotes($perPage = 10, $search = [])
    {
        return $this->repo->getAll($perPage, $search);
    }

    public function getNote($id)
    {
        return $this->repo->find($id);
    }

    public function createNote(array $data)
    {
        return $this->repo->create($data);
    }

    public function updateNote($id, array $data)
    {
        return $this->repo->update($id, $data);
    }

    public function deleteNote($id)
    {
        return $this->repo->delete($id);
    }

    public function getNotesByLead($leadId, $search = [])
    {
        return $this->repo->getNotesByLead($leadId, $search);
    }

    public function getRecentNotes($limit = 10)
    {
        return $this->repo->getRecentNotes($limit);
    }
}