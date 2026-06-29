<?php
namespace App\Repositories\Interfaces;

interface LeadAssignmentRepositoryInterface
{
    public function getAll($perPage = 10,$search=[]);
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getAssignmentsByLead($leadId,$search=[]);
    public function getAssignmentsByUser($userId,$search=[]);
    public function getRecentAssignments($limit = 10);
}