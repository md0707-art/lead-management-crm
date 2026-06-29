<?php

namespace App\Http\Controllers;

use App\Services\MasterDataValueService;
use Illuminate\Http\Request;
use App\Services\DocumentNumberService;

class BaseController extends Controller
{
    protected mixed $loggedInUser;
    protected mixed $userCode;
    public function __construct()
    {
        $allSessions = session()->all();
        $this->loggedInUser = $allSessions['admin_id'];
        $this->userCode = $allSessions['user_code'];
        // Optionally share with all views
        view()->share('loggedInUserId', $this->loggedInUser);
        view()->share('userCode', $this->userCode);
    }

    function getDocumentNumberGenerator($postVal=array())
    {
        return DocumentNumberService::generate($postVal['code']);
    }

    function getMasterDataKeyValue($postVal=array())
    {
        return MasterDataValueService::getValuesByCode($postVal['code']);
    }
//End
}
