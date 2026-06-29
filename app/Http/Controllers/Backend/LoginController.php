<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Services\LoginService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function __construct(protected LoginService $loginService) {

    }
    function adminLogin(){
        return view('backend.login.login');
    }

    public function login(LoginRequest $request): RedirectResponse{
        if ($this->loginService->login($request->validated())) {
            return redirect()->route('admin-dashboard');
        }
        return redirect()->back()->withErrors(['email' => 'Try again email ',
            'password'=>'Try again Password'
        ]);
    }

    public function logout(): RedirectResponse
    {
        $this->loginService->logout();
        return redirect()->route('admin-login');
    }
    //End
}
