<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use App\Events\UserRegistered;
use App\Events\UserLoggedin;

class AuthService
{
    public function register(array $data): array
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        event(new UserRegistered($user));

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function login(array $data): ?array
    {
        $user = User::where('email', $data['email'])->first();

        if ($user && password_verify($data['password'], $user->password)) {
            // delete old tokens if exists
            // if ($user->tokens()->exists()) {
            //     $user->tokens()->delete();
            // }
            $token = $user->createToken('auth_token')->plainTextToken;

            event(new UserLoggedin($user));

            return [
                'user' => $user,
                'token' => $token,
            ];
        }

        return null;
    }

    public function logout(Request $request): void
    {
        $request->user()->currentAccessToken()->delete();

        // Logout from all devices
        $request->user()->tokens()->delete();
    }

    public function profile(User $user): User
    {
        return $user;
    }

    public function updateProfile(User $user, $data): User
    {
        $user->update($data);
        return $user;
    }

    public function deleteAccount(User $user): void
    {
        $user->tokens()->delete();
        $user->delete();
    }

    public function changePassword(User $user, $data): array
    {
        if (!Hash::check($data['current_password'], $user->password)) {
            return [
                "success" => false,
                "message" => "Current password is incorrect"
            ];
        }

        if (Hash::check($data['new_password'], $user->password)) {
            return [
                "success" => false,
                "message" => "New password cannot be the same as the current password"
            ];
        }

        $user->update([
            'password' => bcrypt($data['new_password']),
        ]);

        return [
            "success" => true,
            "message" => "Password changed successfully"
        ];
    }

    public function sendResetLink(string $email): bool
    {
        $status = Password::sendResetLink(['email' => $email]);
        return $status === Password::RESET_LINK_SENT;
    }

    public function resetPassword(array $data): array
    {
        $status = Password::reset(
            [
                'email' => $data['email'],
                'password' => $data['password'],
                'password_confirmation' => $data['password_confirmation'],
                'token' => $data['token'],
            ],
            function ($user) use ($data) {
                $user->forceFill([
                    'password' => Hash::make($data['password']),
                ])->save();

                $user->tokens()->delete();
            }
        );

        return [
            'success' => $status === Password::PASSWORD_RESET,
            'message' => __($status)
        ];
    }
}
