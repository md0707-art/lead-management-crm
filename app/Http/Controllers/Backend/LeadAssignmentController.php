<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\LeadAssignmentService;
use App\Http\Requests\StoreLeadAssignmentRequest;
use App\Http\Requests\UpdateLeadAssignmentRequest;
use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\User;

class LeadAssignmentController extends Controller
{
    protected $service;

    public function __construct(LeadAssignmentService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $perPage = $request->get('perPage', 10);
        
        $search = [
            'doc_no' => $request->get('doc_no'),
            'lead_name' => $request->get('lead_name'),
            'assigned_to' => $request->get('assigned_to'),
            'assigned_by' => $request->get('assigned_by'),
            'assigned_date' => $request->get('assigned_date'),
            'global_search' => $request->get('search'),
        ];
        
        $assignments = $this->service->getAllAssignments($perPage, $search);

        return view('backend.lead_assignments.index', compact('assignments'));
    }

    public function create()
    {
        $leads = Lead::all();
        $users = User::all();
        
        return view('backend.lead_assignments.create', compact('leads', 'users'));
    }

    public function store(StoreLeadAssignmentRequest $request)
    {
        $this->service->createAssignment($request->validated());

        return redirect()
            ->route('lead-assignments.index')
            ->with('success', 'Lead assigned successfully.');
    }

    public function show($id)
    {
        $assignment = $this->service->getAssignment($id);

        return view('backend.lead_assignments.show', compact('assignment'));
    }

    public function edit($id)
    {
        $assignment = $this->service->getAssignment($id);
        $leads = Lead::all();
        $users = User::all();

        return view('backend.lead_assignments.edit', compact('assignment', 'leads', 'users'));
    }

    public function update(UpdateLeadAssignmentRequest $request, $id)
    {
        $this->service->updateAssignment($id, $request->validated());

        return redirect()
            ->route('lead-assignments.index')
            ->with('success', 'Lead assignment updated successfully.');
    }

    public function destroy($id)
    {
        $this->service->deleteAssignment($id);

        return redirect()
            ->route('lead-assignments.index')
            ->with('success', 'Lead assignment deleted successfully.');
    }

    public function byLead(Request $request, $leadId)
    {
        $search = [
            'assigned_to' => $request->get('assigned_to'),
            'assigned_date' => $request->get('assigned_date'),
        ];
        
        $assignments = $this->service->getAssignmentsByLead($leadId, $search);
        $lead = Lead::findOrFail($leadId);

        return view('backend.lead_assignments.by_lead', compact('assignments', 'lead'));
    }

    public function byUser(Request $request, $userId)
    {
        $search = [
            'lead_name' => $request->get('lead_name'),
            'assigned_date' => $request->get('assigned_date'),
        ];
        
        $assignments = $this->service->getAssignmentsByUser($userId, $search);
        $user = User::findOrFail($userId);

        return view('backend.lead_assignments.by_user', compact('assignments', 'user'));
    }
}