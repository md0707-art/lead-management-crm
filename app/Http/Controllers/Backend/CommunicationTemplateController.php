<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommunicationTemplateRequest;
use App\Http\Requests\UpdateCommunicationTemplateRequest;
use App\Services\CommunicationTemplateService;
use Illuminate\Http\Request;

class CommunicationTemplateController extends Controller
{
    public function __construct(protected CommunicationTemplateService $templateService) {}

    public function index()
    {
        $templates = $this->templateService->list();
        return view('backend.communicationTemplate.template_list', compact('templates'));
    }

    public function create()
    {
        return view('backend.communicationTemplate.template_add');
    }

    public function store(StoreCommunicationTemplateRequest $request)
    {
        $this->templateService->store($request->validated());
        return redirect()->route('templates.index');
    }

    public function edit($id)
    {
        $template = $this->templateService->find($id);
        return view('backend.communicationTemplate.template_add', compact('template'));
    }

    public function update(UpdateCommunicationTemplateRequest $request, $id)
    {
        $this->templateService->update($id, $request->validated());
        return redirect()->route('templates.index');
    }

    public function destroy($id)
    {
        $this->templateService->delete($id);
        return redirect()->route('templates.index');
    }

}
