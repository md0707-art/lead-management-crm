<?php
namespace App\Repositories\Implementations;

use App\Models\LeadActivity;
use App\Repositories\Interfaces\LeadActivityRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class LeadActivityRepository implements LeadActivityRepositoryInterface
{
    public function getAll($perPage = 10, $search = [])
    {
        $query = LeadActivity::with('lead');

        // Apply search filters
        if (!empty($search)) {
            // Search by document number
            if (isset($search['doc_no']) && !empty($search['doc_no'])) {
                $query->where('doc_no', 'like', '%' . $search['doc_no'] . '%');
            }
            
            // Search by lead name
            if (isset($search['lead_name']) && !empty($search['lead_name'])) {
                $query->whereHas('lead', function($q) use ($search) {
                    $q->where('lead_name', 'like', '%' . $search['lead_name'] . '%');
                });
            }
            
            // Search by activity type
            if (isset($search['activity_type']) && !empty($search['activity_type'])) {
                $query->where('activity_type', 'like', '%' . $search['activity_type'] . '%');
            }
            
            // Search by activity date
            if (isset($search['activity_date']) && !empty($search['activity_date'])) {
                $query->whereDate('activity_date', $search['activity_date']);
            }
            
            // Global search across multiple fields
            if (isset($search['global_search']) && !empty($search['global_search'])) {
                $searchTerm = $search['global_search'];
                $query->where(function($q) use ($searchTerm) {
                    $q->where('doc_no', 'like', '%' . $searchTerm . '%')
                      ->orWhere('activity_type', 'like', '%' . $searchTerm . '%')
                      ->orWhere('description', 'like', '%' . $searchTerm . '%')
                      ->orWhereHas('lead', function($q2) use ($searchTerm) {
                          $q2->where('lead_name', 'like', '%' . $searchTerm . '%');
                      });
                });
            }
        }

        return $query->latest()->paginate($perPage);
    }

    public function find($id)
    {
        return LeadActivity::with('lead')->findOrFail($id);
    }

    public function create(array $data)
    {
        return LeadActivity::create($data);
    }

    public function update($id, array $data)
    {
        $activity = LeadActivity::findOrFail($id);
        $activity->update($data);
        return $activity;
    }

    public function delete($id)
    {
        $activity = LeadActivity::findOrFail($id);
        return $activity->delete();
    }

    public function getActivitiesByLead($leadId, $search = [])
    {
        $query = LeadActivity::with('lead')->where('lead_id', $leadId);

        // Apply search filters if provided
        if (!empty($search)) {
            if (isset($search['activity_type']) && !empty($search['activity_type'])) {
                $query->where('activity_type', 'like', '%' . $search['activity_type'] . '%');
            }
            
            if (isset($search['activity_date']) && !empty($search['activity_date'])) {
                $query->whereDate('activity_date', $search['activity_date']);
            }
        }

        return $query->latest()->get();
    }

    public function getUpcomingFollowups($days = 7)
{
    $startDate = now()->startOfDay(); 
    $endDate = now()->addDays($days)->endOfDay(); 
    
    return LeadActivity::with('lead')
        ->whereNotNull('next_followup_date')
        ->where('next_followup_date', '>=', $startDate) 
        ->where('next_followup_date', '<=', $endDate)
        ->orderBy('next_followup_date')
        ->get();
}
}