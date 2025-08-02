<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\Auth\AuthService;

/**
 * Controller for handling user authentication operations.
 */
class AuthController extends Controller
{
    protected $authService;

    /**
     * Initialize controller with auth service dependency.
     */
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Register a new user.
     */
    public function register(RegisterRequest $request)
    {
        $user = $this->authService->register($request->validated());

        return response()->json([
            'message' => 'User Registered Successfully',
            'user' => $user
        ], 201);
    }

    /**
     * Authenticate user and return token.
     */
    public function login(LoginRequest $request)
    {
        $result = $this->authService->login($request->validated());

        if ($result['status'] === 'error') {
            return response()->json([
                'message' => 'Invalid email or password'
            ], 401);
        }

        return response()->json([
            'message' => 'Login Successful',
            'user' => $result['user'],
            'token' => $result['token']
        ], 200);
    }

    /**
     * Logout user and revoke token.
     */
    public function logout(Request $request)
    {
        $this->authService->logout($request->user());

        return response()->json([
            'message' => 'Logged out successfully'
        ], 200);
    }
}

