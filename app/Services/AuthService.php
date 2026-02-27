<?php

namespace App\Services;

use App\DTos\LoginDTO;
use App\Repositories\Users\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(private UserRepositoryInterface $userRepositoryInterface){}
    public function login(LoginDTO $userDto)
    {
        $user = $this->userRepositoryInterface->findByEmail($userDto->email);
        if (!$user || !Hash::check($userDto->password, $user->password)) {
            throw new \Exception('Invalid credentials.');
        }
        $token = $user->createToken('authToken')->plainTextToken;
        $user->token = $token;
        return $user;
    }
}