<?php
namespace App\Repositories\Implementations;

use App\Models\LeadAssignment;
use App\Repositories\Interfaces\LeadAssignmentRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class LeadAssignmentRepository implements LeadAssignmentRepositoryInterface
{
    public function getAll($perPage = 10, $search = [])
    {
        $query = LeadAssignment::with(['lead', 'user', 'assignedBy']);

        if (!empty($search)) {
            if (isset($search['doc_no']) && !empty($search['doc_no'])) {
                $query->where('doc_no', 'like', '%' . $search['doc_no'] . '%');
            }
            
            if (isset($search['lead_name']) && !empty($search['lead_name'])) {
                $query->whereHas('lead', function($q) use ($search) {
                    $q->where('lead_name', 'like', '%' . $search['lead_name'] . '%');
                });
            }
            
            if (isset($search['assigned_to']) && !empty($search['assigned_to'])) {
                $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search['assigned_to'] . '%');
                });
            }
            
            if (isset($search['assigned_by']) && !empty($search['assigned_by'])) {
                $query->whereHas('assignedBy', function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search['assigned_by'] . '%');
                });
            }
            
            if (isset($search['assigned_date']) && !empty($search['assigned_date'])) {
                $query->whereDate('assigned_date', $search['assigned_date']);
            }
            
            if (isset($search['global_search']) && !empty($search['global_search'])) {
                $searchTerm = $search['global_search'];
                $query->where(function($q) use ($searchTerm) {
                    $q->where('doc_no', 'like', '%' . $searchTerm . '%')
                      ->orWhereHas('lead', function($q2) use ($searchTerm) {
                          $q2->where('lead_name', 'like', '%' . $searchTerm . '%');
                      })
                      ->orWhereHas('user', function($q2) use ($searchTerm) {
                          $q2->where('name', 'like', '%' . $searchTerm . '%');
                      })
                      ->orWhereHas('assignedBy', function($q2) use ($searchTerm) {
                          $q2->where('name', 'like', '%' . $searchTerm . '%');
                      });
                });
            }
        }

        return $query->latest()->paginate($perPage);
    }

    public function find($id)
    {
        return LeadAssignment::with(['lead', 'user', 'assignedBy'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return LeadAssignment::create($data);
    }

    public function update($id, array $data)
    {
        $assignment = LeadAssignment::findOrFail($id);
        $assignment->update($data);
        return $assignment;
    }

    public function delete($id)
    {
        $assignment = LeadAssignment::findOrFail($id);
        return $assignment->delete();
    }

    public function getAssignmentsByLead($leadId, $search = [])
    {
        $query = LeadAssignment::with(['user', 'assignedBy'])
            ->where('lead_id', $leadId);

        if (!empty($search)) {
            if (isset($search['assigned_to']) && !empty($search['assigned_to'])) {
                $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search['assigned_to'] . '%');
                });
            }
            
            if (isset($search['assigned_date']) && !empty($search['assigned_date'])) {
                $query->whereDate('assigned_date', $search['assigned_date']);
            }
        }

        return $query->latest()->get();
    }

    public function getAssignmentsByUser($userId, $search = [])
    {
        $query = LeadAssignment::with(['lead', 'assignedBy'])
            ->where('user_id', $userId);

        if (!empty($search)) {
            if (isset($search['lead_name']) && !empty($search['lead_name'])) {
                $query->whereHas('lead', function($q) use ($search) {
                    $q->where('lead_name', 'like', '%' . $search['lead_name'] . '%');
                });
            }
            
            if (isset($search['assigned_date']) && !empty($search['assigned_date'])) {
                $query->whereDate('assigned_date', $search['assigned_date']);
            }
        }

        return $query->latest()->get();
    }

    public function getRecentAssignments($limit = 10)
    {
        return LeadAssignment::with(['lead', 'user'])
            ->latest()
            ->limit($limit)
            ->get();
    }
}