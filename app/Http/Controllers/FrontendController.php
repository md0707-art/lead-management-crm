<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontendController extends Controller
{
    /*Home Page*/
    function index()
    {
        return view('portal.home',array());
    }
    function aboutUs()
    {
        return view('portal.about',array());
    }

    function contactUs()
    {
        return view('portal.contact',array());
    }
//End
}
