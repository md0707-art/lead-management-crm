<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\LeadStatusRepositoryInterface;
use App\Http\Requests\StoreLeadStatusRequest;
use App\Http\Requests\UpdateLeadStatusRequest;
use Illuminate\Http\Request;

class LeadStatusController extends Controller
{
    protected $leadStatusRepository;

    public function __construct(LeadStatusRepositoryInterface $leadStatusRepository)
    {
        $this->leadStatusRepository = $leadStatusRepository;
    }

    public function index(Request $request)
    {
        $perPage = $request->get('perPage', 10);
        
        $search = [
            'doc_no' => $request->get('doc_no'),
            'status_name' => $request->get('status_name'),
            'status' => $request->get('status'),
            'global_search' => $request->get('search'),
        ];
        
        $statuses = $this->leadStatusRepository->getAll($perPage, $search);

        return view('backend.lead_statuses.index', compact('statuses'));
    }

    public function create()
    {
        return view('backend.lead_statuses.create');
    }

    public function store(StoreLeadStatusRequest $request)
    {
        $validated = $request->validated();
        
        $this->leadStatusRepository->create($validated);

        return redirect()
            ->route('lead-statuses.index')
            ->with('success', 'Lead status created successfully.');
    }

    public function show($id)
    {
        $status = $this->leadStatusRepository->find($id);
        
        if (!$status) {
            return redirect()->route('lead-statuses.index')
                ->with('error', 'Lead status not found.');
        }

        return view('backend.lead_statuses.show', compact('status'));
    }

    public function edit($id)
    {
        $status = $this->leadStatusRepository->find($id);
        
        if (!$status) {
            return redirect()->route('lead-statuses.index')
                ->with('error', 'Lead status not found.');
        }

        return view('backend.lead_statuses.edit', compact('status'));
    }

    public function update(UpdateLeadStatusRequest $request, $id)
    {
        $validated = $request->validated();
        
        $this->leadStatusRepository->update($id, $validated);

        return redirect()
            ->route('lead-statuses.index')
            ->with('success', 'Lead status updated successfully.');
    }

    public function destroy($id)
    {
        $status = $this->leadStatusRepository->find($id);
        
        if (!$status) {
            return redirect()->route('lead-statuses.index')
                ->with('error', 'Lead status not found.');
        }

        if ($status->leads()->count() > 0) {
            return redirect()
                ->route('lead-statuses.index')
                ->with('error', 'Cannot delete lead status. It is being used by one or more leads.');
        }

        $this->leadStatusRepository->delete($id);

        return redirect()
            ->route('lead-statuses.index')
            ->with('success', 'Lead status deleted successfully.');
    }
}