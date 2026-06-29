<?php
namespace App\Repositories\Implementations;

use App\Models\LeadStatus;
use App\Repositories\Interfaces\LeadStatusRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class LeadStatusRepository implements LeadStatusRepositoryInterface
{
    public function getAll($perPage = 10, $search = [])
    {
        $query = LeadStatus::query();

        // Apply search filters
        if (!empty($search)) {
            // Search by document number
            if (isset($search['doc_no']) && !empty($search['doc_no'])) {
                $query->where('doc_no', 'like', '%' . $search['doc_no'] . '%');
            }
            
            // Search by status name
            if (isset($search['status_name']) && !empty($search['status_name'])) {
                $query->where('status_name', 'like', '%' . $search['status_name'] . '%');
            }
            
            // Search by status
            if (isset($search['status']) && $search['status'] !== '') {
                $query->where('is_active', $search['status']);
            }
            
            // Global search across multiple fields
            if (isset($search['global_search']) && !empty($search['global_search'])) {
                $searchTerm = $search['global_search'];
                $query->where(function($q) use ($searchTerm) {
                    $q->where('doc_no', 'like', '%' . $searchTerm . '%')
                      ->orWhere('status_name', 'like', '%' . $searchTerm . '%')
                      ->orWhere('description', 'like', '%' . $searchTerm . '%');
                });
            }
        }

        return $query->latest()->paginate($perPage);
    }

    public function find($id)
    {
        return LeadStatus::find($id);
    }

    public function create(array $data)
    {
        return LeadStatus::create($data);
    }

    public function update($id, array $data)
    {
        $leadStatus = LeadStatus::findOrFail($id);
        $leadStatus->update($data);
        return $leadStatus;
    }

    public function delete($id)
    {
        $leadStatus = LeadStatus::findOrFail($id);
        return $leadStatus->delete();
    }

    public function getActiveStatus()
    {
        return LeadStatus::where('is_active', true)->get();
    }

    public function getDefaultStatuses()
    {
        return LeadStatus::whereIn('status_name', ['New', 'Contacted', 'Qualified'])->get();
    }
}