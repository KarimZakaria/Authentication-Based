<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuthService;
use App\Models\User;

class LoginController extends Controller
{
    use ApiResponseTrait;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(LoginRequest $request)
    {
        $data = $request->validated();

        $result = $this->authService->login($data);

        if ($result) {
            return $this->successResponse($result, 'User logged in successfully', 200);
        }

        return $this->errorResponse('Invalid credentials', 401);
    }

}
