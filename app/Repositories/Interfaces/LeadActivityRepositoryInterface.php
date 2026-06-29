<?php
namespace App\Repositories\Interfaces;

interface LeadActivityRepositoryInterface
{
    public function getAll($perPage = 10, $search = []); // FIXED: Added search parameter
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getActivitiesByLead($leadId, $search = []); 
    public function getUpcomingFollowups($days = 7); 
}