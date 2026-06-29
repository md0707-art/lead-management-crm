<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\LeadContactService;
use App\Http\Requests\StoreLeadContactRequest;
use App\Http\Requests\UpdateLeadContactRequest;
use Illuminate\Http\Request;
use App\Models\Lead;

class LeadContactController extends Controller
{
    protected $service;

    public function __construct(LeadContactService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $perPage = $request->get('perPage', 10);
        
        $search = [
            'doc_no' => $request->get('doc_no'),
            'lead_name' => $request->get('lead_name'),
            'contact_name' => $request->get('contact_name'),
            'designation' => $request->get('designation'),
            'email' => $request->get('email'),
            'phone' => $request->get('phone'),
            'global_search' => $request->get('search'),
        ];
        
        $contacts = $this->service->getAllContacts($perPage, $search);

        return view('backend.lead_contacts.index', compact('contacts'));
    }

    public function create()
    {
        $leads = Lead::all();
        
        return view('backend.lead_contacts.create', compact('leads'));
    }

    public function store(StoreLeadContactRequest $request)
    {
        $this->service->createContact($request->validated());

        return redirect()
            ->route('lead-contacts.index')
            ->with('success', 'Lead contact created successfully.');
    }

    public function show($id)
    {
        $contact = $this->service->getContact($id);

        return view('backend.lead_contacts.show', compact('contact'));
    }

    public function edit($id)
    {
        $contact = $this->service->getContact($id);
        $leads = Lead::all();

        return view('backend.lead_contacts.edit', compact('contact', 'leads'));
    }

    public function update(UpdateLeadContactRequest $request, $id)
    {
        $this->service->updateContact($id, $request->validated());

        return redirect()
            ->route('lead-contacts.index')
            ->with('success', 'Lead contact updated successfully.');
    }

    public function destroy($id)
    {
        $this->service->deleteContact($id);

        return redirect()
            ->route('lead-contacts.index')
            ->with('success', 'Lead contact deleted successfully.');
    }

    public function byLead(Request $request, $leadId)
    {
        $search = [
            'contact_name' => $request->get('contact_name'),
            'designation' => $request->get('designation'),
            'email' => $request->get('email'),
            'phone' => $request->get('phone'),
        ];
        
        $contacts = $this->service->getContactsByLead($leadId, $search);
        $lead = Lead::findOrFail($leadId);

        return view('backend.lead_contacts.by_lead', compact('contacts', 'lead'));
    }
}