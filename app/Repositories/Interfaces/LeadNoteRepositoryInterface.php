<?php
namespace App\Repositories\Interfaces;

interface LeadNoteRepositoryInterface
{
    public function getAll($perPage = 10, $search = []); // FIXED: Added search parameter
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getNotesByLead($leadId, $search = []); // FIXED: Added search parameter
    public function getRecentNotes($limit = 10);
}