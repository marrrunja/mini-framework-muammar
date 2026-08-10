<?php 

namespace App\Services;

use App\Models\User;


class AuthService 
{
    private User $user;
    public function __construct() 
    {
        $this->user = new User();
    }

}