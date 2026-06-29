<?php
// app/Http\Controllers/Backend/LeadController.php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\LeadService;
use App\Http\Requests\StoreLeadRequest;
use App\Http\Requests\UpdateLeadRequest;
use Illuminate\Http\Request;
use App\Models\LeadSource;
use App\Models\LeadStatus;
use App\Models\User;

class LeadController extends Controller
{
    protected $service;

    public function __construct(LeadService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $perPage = $request->get('perPage', 10);
        
        // Get search parameters
        $search = [
            'lead_title' => $request->get('lead_name'), // Changed to match form field
            'phone' => $request->get('phone'),
            'email' => $request->get('email'),
            'assigned_to' => $request->get('assigned_to'),
        ];
        
        $leads = $this->service->getAllLeads($perPage, $search);

        return view('backend.leads.index', compact('leads'));
    }

    public function create()
    {
        $sources = LeadSource::all();
        $statuses = LeadStatus::all();
        $users = User::all();
        
        return view('backend.leads.create', compact('sources', 'statuses', 'users'));
    }

    public function store(StoreLeadRequest $request)
    {
        $data = $request->validated();
        $this->service->createLead($data);

        return redirect()
            ->route('leads.index')
            ->with('success', 'Lead created successfully.');
    }

    public function show($id)
    {
        $lead = $this->service->getLead($id);
        $lead = $lead->load(['notes.user', 'source', 'status', 'assignedUser', 'creator']);
        
        return view('backend.leads.show', compact('lead'));
    }

    public function edit($id)
    {
        $lead = $this->service->getLead($id);
        $sources = LeadSource::all();
        $statuses = LeadStatus::all();
        $users = User::all();

        // Pass party data to form for editing
        return view('backend.leads.edit', compact('lead', 'sources', 'statuses', 'users'));
    }

    public function update(UpdateLeadRequest $request, $id)
    {
        $this->service->updateLead($id, $request->validated());

        return redirect()
            ->route('leads.index')
            ->with('success', 'Lead updated successfully.');
    }

    public function destroy($id)
    {
        $this->service->deleteLead($id);

        return redirect()
            ->route('leads.index')
            ->with('success', 'Lead deleted successfully.');
    }
}