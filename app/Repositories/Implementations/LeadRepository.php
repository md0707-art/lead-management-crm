<?php
// app/Repositories/Implementations/LeadRepository.php

namespace App\Repositories\Implementations;

use App\Repositories\Interfaces\LeadRepositoryInterface;
use App\Models\Lead;

class LeadRepository implements LeadRepositoryInterface
{
    public function getAll($perPage = 10, $search = [])
    {
        $query = Lead::with(['party', 'status', 'assignedUser', 'source']);
        
        // Apply search filters
        if (!empty($search['lead_title'])) {
            $query->where('lead_name', 'like', '%' . $search['lead_title'] . '%');
        }
        
        if (!empty($search['phone'])) {
            $query->whereHas('party', function($q) use ($search) {
                $q->where('phone', 'like', '%' . $search['phone'] . '%');
            });
        }
        
        if (!empty($search['email'])) {
            $query->whereHas('party', function($q) use ($search) {
                $q->where('email', 'like', '%' . $search['email'] . '%');
            });
        }
        
        if (!empty($search['assigned_to'])) {
            $query->whereHas('assignedUser', function($q) use ($search) {
                $q->where('name', 'like', '%' . $search['assigned_to'] . '%');
            });
        }
        
        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function find($id)
    {
        return Lead::with(['party', 'status', 'assignedUser', 'source'])->findOrFail($id);
    }

    public function create(array $data)
    {
        // Note: We'll use LeadPartyService instead
        return Lead::create($data);
    }

    public function update($id, array $data)
    {
        $lead = Lead::findOrFail($id);
        $lead->update($data);
        return $lead;
    }

    public function delete($id)
    {
        return Lead::destroy($id);
    }
}