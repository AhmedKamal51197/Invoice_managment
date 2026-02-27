<?php 
namespace App\Http\Controllers;

use App\DTos\LoginDTO;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Repositories\Users\UserRepositoryInterface;
use App\Services\AuthService;
use App\Traits\ApiResponse;

class UserController extends Controller
{
    public function login(LoginRequest $request , AuthService $authService)
    {
        $validated = $request->validated();
        $userDto = LoginDTO::fromRequest($validated);
        try {
            $user = $authService->login($userDto);   
            return ApiResponse::success( message:'Login successful',data: new UserResource($user));
        } catch (\Exception $e) {
            return ApiResponse::error('Login failed: ' . $e->getMessage(), 401);
        }        
    }
}