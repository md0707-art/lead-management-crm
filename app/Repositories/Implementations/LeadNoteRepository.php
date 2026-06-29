<?php
namespace App\Repositories\Implementations;

use App\Models\LeadNote;
use App\Repositories\Interfaces\LeadNoteRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class LeadNoteRepository implements LeadNoteRepositoryInterface
{
    public function getAll($perPage = 10, $search = [])
    {
        $query = LeadNote::with(['lead', 'user']);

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
            
            // Search by added by user
            if (isset($search['added_by']) && !empty($search['added_by'])) {
                $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search['added_by'] . '%');
                });
            }
            
            // Search by note content
            if (isset($search['note']) && !empty($search['note'])) {
                $query->where('note', 'like', '%' . $search['note'] . '%');
            }
            
            // Search by created date
            if (isset($search['created_date']) && !empty($search['created_date'])) {
                $query->whereDate('created_at', $search['created_date']);
            }
            
            // Global search across multiple fields
            if (isset($search['global_search']) && !empty($search['global_search'])) {
                $searchTerm = $search['global_search'];
                $query->where(function($q) use ($searchTerm) {
                    $q->where('doc_no', 'like', '%' . $searchTerm . '%')
                      ->orWhere('note', 'like', '%' . $searchTerm . '%')
                      ->orWhereHas('lead', function($q2) use ($searchTerm) {
                          $q2->where('lead_name', 'like', '%' . $searchTerm . '%');
                      })
                      ->orWhereHas('user', function($q2) use ($searchTerm) {
                          $q2->where('name', 'like', '%' . $searchTerm . '%');
                      });
                });
            }
        }

        return $query->latest()->paginate($perPage);
    }

    public function find($id)
    {
        return LeadNote::with(['lead', 'user'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return LeadNote::create($data);
    }

    public function update($id, array $data)
    {
        $note = LeadNote::findOrFail($id);
        $note->update($data);
        return $note;
    }

    public function delete($id)
    {
        $note = LeadNote::findOrFail($id);
        return $note->delete();
    }

    public function getNotesByLead($leadId, $search = [])
    {
        $query = LeadNote::with('user')
            ->where('lead_id', $leadId);

        // Apply search filters if provided
        if (!empty($search)) {
            if (isset($search['added_by']) && !empty($search['added_by'])) {
                $query->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search['added_by'] . '%');
                });
            }
            
            if (isset($search['note']) && !empty($search['note'])) {
                $query->where('note', 'like', '%' . $search['note'] . '%');
            }
            
            if (isset($search['created_date']) && !empty($search['created_date'])) {
                $query->whereDate('created_at', $search['created_date']);
            }
        }

        return $query->latest()->get();
    }

    public function getRecentNotes($limit = 10)
    {
        return LeadNote::with(['lead', 'user'])
            ->latest()
            ->limit($limit)
            ->get();
    }
}