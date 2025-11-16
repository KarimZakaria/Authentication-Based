<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Services\AuthService;
use App\Http\Requests\Auth\PasswordUpdateRequest;
use App\Http\Requests\Auth\ProfileUpdateRequest;

class ProfileController extends Controller
{
    use ApiResponseTrait;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function profile(Request $request)
    {
        $user = $this->authService->profile($request->user());
        return $this->successResponse($user, 'User profile retrieved successfully', 200);
    }

    public function update_profile(ProfileUpdateRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();
        $user = $this->authService->updateProfile($user, $data);
        return $this->successResponse($user, 'User profile updated successfully', 200);
    }

    public function delete_account(Request $request)
    {
        $user = $request->user();
        $this->authService->deleteAccount($user);
        return $this->successResponse(null, 'User account deleted successfully', 200);
    }

    public function change_password(PasswordUpdateRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();

        $isChanged = $this->authService->changePassword($user, $data);

        if (!$isChanged) {
            return $this->errorResponse($isChanged['message'], 400);
        }

        return $this->successResponse(null, $isChanged['message'], 200);
    }

    public function notifications(Request $request)
    {
        $user = $request->user();

        $notifications = $user->notifications()->get();

        return $this->successResponse($notifications, 'User notifications retrieved successfully', 200);
    }

    public function markNotificationsAsRead(Request $request, $id)
    {
        $user = $request->user();

        $notification = $user->unreadNotifications()->find($id);

        if ($notification) {
            $notification->markAsRead();
            return $this->successResponse(null, 'Notification marked as read', 200);
        }

        return $this->errorResponse('Notification not found', 404);
    }

    public function markAllNotificationsAsRead(Request $request)
    {
        $user = $request->user();

        $user->unreadNotifications()->update(['read_at' => now()]);

        return $this->successResponse(null, 'All notifications marked as read', 200);
    }


}
