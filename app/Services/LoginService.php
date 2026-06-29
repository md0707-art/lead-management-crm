<?php
namespace App\Services;

use App\Repositories\Interfaces\LoginRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginService
{
    public function __construct(protected LoginRepositoryInterface $loginRepo) {}

    public function login(array $credentials)
    {
        $user = $this->loginRepo->findByEmail($credentials['email']);
        if ($user && Hash::check($credentials['password'], $user->password)) {
            Session::put('admin_logged_in', true);
            Session::put('admin_id', $user->id);
            Session::put('admin_email', $user->email);
            Session::put('user_code', $user->document_number);
            return true;
        }

        return false;
    }

    public function logout()
    {
        Session::flush();
    }

    public function isLoggedIn(): bool
    {
        return Session::has('admin_id');
    }
//End
}
