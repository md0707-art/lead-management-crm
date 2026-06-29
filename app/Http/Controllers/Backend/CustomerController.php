<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    function index(){
        return view('backend.customer.customer_list');
    }

    function add()
    {
       return view('backend.customer.customer_add');
    }
    //End
}
