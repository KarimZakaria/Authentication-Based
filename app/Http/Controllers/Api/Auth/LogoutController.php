<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Services\AuthService;


class LogoutController extends Controller
{
    use ApiResponseTrait;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request);

        return $this->successResponse(null, 'User logged out successfully', 200);
    }
}
