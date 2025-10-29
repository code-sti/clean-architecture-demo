<?php

namespace App\Services;

use App\Models\User;


class UserService
{
    public function storeUser(array $data)
    {
        return User::create($data);
    }

    public function getAllUsers()
    {
        return User::all();
    }
}
