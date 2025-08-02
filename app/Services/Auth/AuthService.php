<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Service class for handling authentication operations.
 */
class AuthService
{
    /**
     * Register a new user with hashed password.
     */
    public function register(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        return User::create($data);
    }

    /**
     * Authenticate user and generate API token.
     */
    public function login(array $credentials)
    {
        if (!Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            return ['status' => 'error'];
        }

        $user = User::where('email', $credentials['email'])->first();
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'status' => 'success',
            'user' => $user,
            'token' => $token
        ];
    }

    /**
     * Logout user and revoke current access token.
     */
    public function logout($user): void
    {
        $user->currentAccessToken()->delete();
    }
}
