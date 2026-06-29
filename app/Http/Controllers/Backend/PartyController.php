<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\BaseController;
use App\Http\Requests\StorePartyRequest;
use App\Http\Requests\UpdatePartyRequest;
use App\Services\PartyService;
use Illuminate\Http\Request;

class PartyController extends BaseController
{

    public function __construct(protected PartyService $partyService) {
        parent::__construct();
    }

    public function index()
    {
        $result = $this->partyService->list();
        $data = array('page_title' => 'Parties', 'result' => $result);
        return view('backend.party.party_list', $data);
    }

    public function create()
    {
        $data = array('page_title' => 'Add Party');
        return view('backend.party.party_add',$data);
    }

    public function store(StorePartyRequest $request)
    {
        $postVal = $request->all();
        $docNumber = $this->getDocumentNumberGenerator(array('code' => 'EMP'));
        $postVal['document_number'] = $docNumber['number'];
        $postVal['code'] = $docNumber['formatted'];
        $postVal['created_by'] = $this->userCode;
        $this->partyService->store($postVal);
        return redirect()->route('parties.index')->with('success', 'Party added successfully!');
    }

    public function edit($id)
    {
        $details = $this->partyService->find($id);
        $data = array('page_title' => 'Edit Party','row'=>$details);
        return view('backend.party.party_edit',$data);
    }

    public function update(UpdatePartyRequest $request, $id)
    {
        $postVal = $request->all();
        $postVal['updated_by'] = $this->userCode;
        $this->partyService->update($id, $postVal);
        return redirect()->route('parties.index')->with('success', 'Party updated successfully!');
    }

    public function destroy($id)
    {
        $this->partyService->delete($id);
        return redirect()->route('parties.index');
    }

}
