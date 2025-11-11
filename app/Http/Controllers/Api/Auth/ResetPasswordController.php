<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Services\AuthService;

class ResetPasswordController extends Controller
{
    use ApiResponseTrait;

    public function __invoke(ResetPasswordRequest $request, AuthService $authService)
    {
        $result = $authService->resetPassword($request->validated());

        if (!$result) {
            return $this->errorResponse($result['message']);
        }

        return $this->successResponse(null, $result['message']);
    }
}
