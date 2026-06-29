<?php
namespace App\Repositories\Interfaces;

interface LoginRepositoryInterface
{
    public function findByEmail(string $email);
}
