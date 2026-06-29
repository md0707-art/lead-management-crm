<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\LeadActivityService;
use App\Http\Requests\StoreLeadActivityRequest;
use App\Http\Requests\UpdateLeadActivityRequest;
use Illuminate\Http\Request;

class LeadActivityController extends Controller
{
    protected $service;

    public function __construct(LeadActivityService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $perPage = $request->get('perPage', 10);
        
        // Prepare search array
        $search = [
            'doc_no' => $request->get('doc_no'),
            'lead_name' => $request->get('lead_name'),
            'activity_type' => $request->get('activity_type'),
            'activity_date' => $request->get('activity_date'),
            'global_search' => $request->get('search'),
        ];
        
        $activities = $this->service->getAllActivities($perPage, $search);

        return view('backend.lead_activities.index', compact('activities'));
    }

    public function create()
    {
        // Use the service method to get leads without is_active filter
        $leads = $this->service->getAllLeads();
        
        $activityTypes = ['Call', 'Email', 'Meeting', 'Demo', 'Follow-up', 'Proposal', 'Negotiation', 'Other'];
        
        return view('backend.lead_activities.create', compact('leads', 'activityTypes'));
    }

    public function store(StoreLeadActivityRequest $request)
    {
        $this->service->createActivity($request->validated());

        return redirect()
            ->route('lead-activities.index')
            ->with('success', 'Lead activity created successfully.');
    }

    public function show($id)
    {
        $activity = $this->service->getActivity($id);

        return view('backend.lead_activities.show', compact('activity'));
    }

    public function edit($id)
    {
        $activity = $this->service->getActivity($id);
        
        // Use the service method to get leads without is_active filter
        $leads = $this->service->getAllLeads();
        
        $activityTypes = ['Call', 'Email', 'Meeting', 'Demo', 'Follow-up', 'Proposal', 'Negotiation', 'Other'];

        return view('backend.lead_activities.edit', compact('activity', 'leads', 'activityTypes'));
    }

    public function update(UpdateLeadActivityRequest $request, $id)
    {
        $this->service->updateActivity($id, $request->validated());

        return redirect()
            ->route('lead-activities.index')
            ->with('success', 'Lead activity updated successfully.');
    }

    public function destroy($id)
    {
        $this->service->deleteActivity($id);

        return redirect()
            ->route('lead-activities.index')
            ->with('success', 'Lead activity deleted successfully.');
    }

    public function byLead($leadId)
    {
        $activities = $this->service->getActivitiesByLead($leadId);
        $lead = \App\Models\Lead::findOrFail($leadId);

        return view('backend.lead_activities.by_lead', compact('activities', 'lead'));
    }

    public function upcomingFollowups()
    {
        $followups = $this->service->getUpcomingFollowups();

        return view('backend.lead_activities.upcoming_followups', compact('followups'));
    }
}