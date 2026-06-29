<?php 
namespace App\Repositories\Implementations;

use App\Models\LeadSource;
use App\Repositories\Interfaces\LeadSourceRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class LeadSourceRepository implements LeadSourceRepositoryInterface
{
    public function getAll($perPage = 10, $search = [])
    {
        $query = LeadSource::query();

        // Apply search filters
        if (!empty($search)) {
        
            
            // Search by source name
            if (isset($search['source_name']) && !empty($search['source_name'])) {
                $query->where('source_name', 'like', '%' . $search['source_name'] . '%');
            }
            
            // Search by status
            if (isset($search['status']) && $search['status'] !== '') {
                $query->where('is_active', $search['status']);
            }
            
        
            if (isset($search['global_search']) && !empty($search['global_search'])) {
                $searchTerm = $search['global_search'];
                $query->where(function($q) use ($searchTerm) {
                    $q->where('source_name', 'like', '%' . $searchTerm . '%')
                      ->orWhere('description', 'like', '%' . $searchTerm . '%');
                });
            }
        }

        return $query->latest()->paginate($perPage);
    }

    public function find($id)
    {
        return LeadSource::find($id);
    }

    public function create(array $data)
    {
        return LeadSource::create($data);
    }

    public function update($id, array $data)
    {
        $leadSource = LeadSource::findOrFail($id);
        $leadSource->update($data);
        return $leadSource;
    }

    public function delete($id)
    {
        $leadSource = LeadSource::findOrFail($id);
        return $leadSource->delete();
    }

    public function getActiveSources()
    {
        return LeadSource::where('is_active', true)->get();
    }
}