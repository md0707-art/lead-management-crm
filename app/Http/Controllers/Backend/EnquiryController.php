<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\BaseController;
use App\Http\Controllers\Controller;
use App\Services\EnquiryService;
use Illuminate\Http\Request;

class EnquiryController extends BaseController
{
    protected $enquiryService;
    function __construct(EnquiryService $enquiryService)
    {
        parent::__construct();
        $this->enquiryService = $enquiryService;
    }

    function index()
    {
        $data['pageTitle'] = "All Enquiry";
        $data['result'] = $this->enquiryService->getAll();
        return view('backend.enquiry.enquiry_list', array("data"=>$data));
    }
//End
}
