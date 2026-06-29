<?php
namespace App\Repositories\Implementations;

use App\Models\LeadContact;
use App\Repositories\Interfaces\LeadContactRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class LeadContactRepository implements LeadContactRepositoryInterface
{
    public function getAll($perPage = 10, $search = [])
    {
        $query = LeadContact::with('lead');

        if (!empty($search)) {
            if (isset($search['doc_no']) && !empty($search['doc_no'])) {
                $query->where('doc_no', 'like', '%' . $search['doc_no'] . '%');
            }
            
            if (isset($search['lead_name']) && !empty($search['lead_name'])) {
                $query->whereHas('lead', function($q) use ($search) {
                    $q->where('lead_name', 'like', '%' . $search['lead_name'] . '%');
                });
            }
            
            if (isset($search['contact_name']) && !empty($search['contact_name'])) {
                $query->where('contact_name', 'like', '%' . $search['contact_name'] . '%');
            }
        
            if (isset($search['designation']) && !empty($search['designation'])) {
                $query->where('designation', 'like', '%' . $search['designation'] . '%');
            }
            
            if (isset($search['email']) && !empty($search['email'])) {
                $query->where('email', 'like', '%' . $search['email'] . '%');
            }
            
            if (isset($search['phone']) && !empty($search['phone'])) {
                $query->where('phone', 'like', '%' . $search['phone'] . '%');
            }
            
            if (isset($search['global_search']) && !empty($search['global_search'])) {
                $searchTerm = $search['global_search'];
                $query->where(function($q) use ($searchTerm) {
                    $q->where('doc_no', 'like', '%' . $searchTerm . '%')
                      ->orWhere('contact_name', 'like', '%' . $searchTerm . '%')
                      ->orWhere('designation', 'like', '%' . $searchTerm . '%')
                      ->orWhere('email', 'like', '%' . $searchTerm . '%')
                      ->orWhere('phone', 'like', '%' . $searchTerm . '%')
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
        return LeadContact::with('lead')->findOrFail($id);
    }

    public function create(array $data)
    {
        return LeadContact::create($data);
    }

    public function update($id, array $data)
    {
        $contact = LeadContact::findOrFail($id);
        $contact->update($data);
        return $contact;
    }

    public function delete($id)
    {
        $contact = LeadContact::findOrFail($id);
        return $contact->delete();
    }

    public function getContactsByLead($leadId, $search = [])
    {
        $query = LeadContact::where('lead_id', $leadId);

        if (!empty($search)) {
            if (isset($search['contact_name']) && !empty($search['contact_name'])) {
                $query->where('contact_name', 'like', '%' . $search['contact_name'] . '%');
            }
            
            if (isset($search['designation']) && !empty($search['designation'])) {
                $query->where('designation', 'like', '%' . $search['designation'] . '%');
            }
            
            if (isset($search['email']) && !empty($search['email'])) {
                $query->where('email', 'like', '%' . $search['email'] . '%');
            }
            
            if (isset($search['phone']) && !empty($search['phone'])) {
                $query->where('phone', 'like', '%' . $search['phone'] . '%');
            }
        }

        return $query->latest()->get();
    }

    public function getPrimaryContact($leadId)
    {
        return LeadContact::where('lead_id', $leadId)->first();
    }
}