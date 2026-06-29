<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\LeadNoteService;
use App\Http\Requests\StoreLeadNoteRequest;
use App\Http\Requests\UpdateLeadNoteRequest;
use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\User;

class LeadNoteController extends Controller
{
    protected $service;

    public function __construct(LeadNoteService $service)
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
            'added_by' => $request->get('added_by'),
            'note' => $request->get('note'),
            'created_date' => $request->get('created_date'),
            'global_search' => $request->get('search'),
        ];
        
        $notes = $this->service->getAllNotes($perPage, $search);

        return view('backend.lead_notes.index', compact('notes'));
    }

    public function create()
    {
        $leads = Lead::all();
        $users = User::all();
        
        return view('backend.lead_notes.create', compact('leads', 'users'));
    }

    public function store(StoreLeadNoteRequest $request)
{
    $data = $request->validated();
    
    // Set the current user as the note creator if not specified
    if (!isset($data['user_id'])) {
        $data['user_id'] = auth()->id();
    }
    
    $this->service->createNote($data);

    // Redirect back to the lead details page if coming from there
    if ($request->has('from_lead') || str_contains(url()->previous(), 'leads/')) {
        return redirect()
            ->route('leads.show', $request->lead_id)
            ->with('success', 'Note added successfully.');
    }

    return redirect()
        ->route('lead-notes.index')
        ->with('success', 'Lead note created successfully.');
}

    public function show($id)
    {
        $note = $this->service->getNote($id);

        return view('backend.lead_notes.show', compact('note'));
    }

    public function edit($id)
    {
        $note = $this->service->getNote($id);
        $leads = Lead::all();
        $users = User::all();

        return view('backend.lead_notes.edit', compact('note', 'leads', 'users'));
    }

    public function update(UpdateLeadNoteRequest $request, $id)
    {
        $this->service->updateNote($id, $request->validated());

        return redirect()
            ->route('lead-notes.index')
            ->with('success', 'Lead note updated successfully.');
    }

    public function destroy($id)
    {
        $this->service->deleteNote($id);

        return redirect()
            ->route('lead-notes.index')
            ->with('success', 'Lead note deleted successfully.');
    }

    public function byLead(Request $request, $leadId)
    {
        $search = [
            'added_by' => $request->get('added_by'),
            'note' => $request->get('note'),
            'created_date' => $request->get('created_date'),
        ];
        
        $notes = $this->service->getNotesByLead($leadId, $search);
        $lead = Lead::findOrFail($leadId);

        return view('backend.lead_notes.by_lead', compact('notes', 'lead'));
    }
}