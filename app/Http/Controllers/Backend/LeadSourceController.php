<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\LeadSourceRepositoryInterface;
use App\Http\Requests\StoreLeadSourceRequest;
use App\Http\Requests\UpdateLeadSourceRequest;
use Illuminate\Http\Request;

class LeadSourceController extends Controller
{
    protected $leadSourceRepository;

    public function __construct(LeadSourceRepositoryInterface $leadSourceRepository)
    {
        $this->leadSourceRepository = $leadSourceRepository;
    }

    public function index(Request $request)
    {
        $perPage = $request->get('perPage', 10);
        
        
        $search = [
            'doc_no' => $request->get('doc_no'),
            'source_name' => $request->get('source_name'),
            'status' => $request->get('status'),
            'global_search' => $request->get('search'),
        ];
        
        $sources = $this->leadSourceRepository->getAll($perPage, $search);

        return view('backend.lead_sources.index', compact('sources'));
    }

    public function create()
    {
        return view('backend.lead_sources.create');
    }

    public function store(StoreLeadSourceRequest $request)
    {
        $validated = $request->validated();
        
        $this->leadSourceRepository->create($validated);

        return redirect()
            ->route('lead-sources.index')
            ->with('success', 'Lead source created successfully.');
    }

    public function show($id)
    {
        $source = $this->leadSourceRepository->find($id);
        
        if (!$source) {
            return redirect()->route('lead-sources.index')
                ->with('error', 'Lead source not found.');
        }

        return view('backend.lead_sources.show', compact('source'));
    }

    public function edit($id)
    {
        $source = $this->leadSourceRepository->find($id);
        
        if (!$source) {
            return redirect()->route('lead-sources.index')
                ->with('error', 'Lead source not found.');
        }

        return view('backend.lead_sources.edit', compact('source'));
    }

    public function update(UpdateLeadSourceRequest $request, $id)
    {
        $validated = $request->validated();
        
        $this->leadSourceRepository->update($id, $validated);

        return redirect()
            ->route('lead-sources.index')
            ->with('success', 'Lead source updated successfully.');
    }

    public function destroy($id)
    {
        $source = $this->leadSourceRepository->find($id);
        
        if (!$source) {
            return redirect()->route('lead-sources.index')
                ->with('error', 'Lead source not found.');
        }

        // Check if lead source is being used by any leads
        if ($source->leads()->count() > 0) {
            return redirect()
                ->route('lead-sources.index')
                ->with('error', 'Cannot delete lead source. It is being used by one or more leads.');
        }

        $this->leadSourceRepository->delete($id);

        return redirect()
            ->route('lead-sources.index')
            ->with('success', 'Lead source deleted successfully.');
    }
}