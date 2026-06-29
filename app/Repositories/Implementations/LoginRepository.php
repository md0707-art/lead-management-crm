<?php
namespace App\Repositories\Implementations;

use App\Models\Login;
use App\Repositories\Interfaces\LoginRepositoryInterface;

class LoginRepository implements LoginRepositoryInterface
{
    public function findByEmail(string $email)
    {
        return Login::where('email', $email)->first();
    }
//End
}
