<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;
/*Admin Login*/
require __DIR__.'/admin_login.php';

//Check custom login
Route::middleware('auth.session')->group(function() {
    /*Base common modules start here*/
    require __DIR__ . '/base_common.php';
    /*Base common modules end here*/
    /*Application wise Your Routes start here*/
    require __DIR__ . '/erp_module.php';
    /*Application wise Your Routes End here*/
});
require __DIR__.'/portal_website.php';


// Include lead management routes
require __DIR__ . '/lead.php';

