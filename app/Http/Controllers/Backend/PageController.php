<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\BaseController;
use App\Http\Requests\StorePageRequest;
use App\Services\PageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class PageController extends BaseController
{
    protected $pageService;
    function __construct(PageService $pageService)
    {
        parent::__construct();
        $this->pageService = $pageService;
    }

    function index()
    {
        $data['pageTitle'] = "All Pages";
        $data['result'] = $this->pageService->getAll();
        return view('backend.pages.page_list', array("data"=>$data));
    }

    function add()
    {
        $data['pageTitle'] = "Add Page";
        $data['status'] = get_status();
        return view('backend.pages.page_add', array("data"=>$data));
    }

    function store(StorePageRequest $request)
    {
        $postVal = $request->all();
        $postVal['created_by'] = $this->userCode;
        $this->pageService->store($postVal);
        return redirect()->route('admin-pages')->with('success', 'Page added successfully!');
    }

    function edit($encryptedId)
    {
        try {
            $id = Crypt::decryptString($encryptedId);
            $data['row'] = $this->pageService->getById($id);
            $data['pageTitle'] = "Edit Page";
            $data['status'] = get_status();
            return view('backend.pages.page_edit', array("data"=>$data));
        } catch (\Exception $e) {
            return redirect()->route('admin-pages')->with('error', 'Invalid page ID.');
        }
    }

    function update(StorePageRequest $request)
    {
        $postVal = $request->all();
        $postVal['updated_by'] = $this->userCode;
        $this->pageService->update($postVal,$postVal['id']);
        return redirect()->route('admin-pages')->with('success', 'Page updated successfully!');
    }
    //End
}
