<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Services\AuthService;
use App\Http\Requests\Auth\ForgotPasswordRequest;

class ForgotPasswordController extends Controller
{
    use ApiResponseTrait;

    // use invoke, only one method done.
    public function __invoke(ForgotPasswordRequest $request, AuthService $authService)
    {
        $isSentResetLink = $authService->sendResetLink($request->validated()['email']);

        if (!$isSentResetLink) {
            return $this->errorResponse('Failed to send password reset link. Please try again.', 500);
        }

        return $this->successResponse(null, 'Password reset link sent successfully', 200);
    }
}
