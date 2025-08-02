<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\Admin\CreateUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use Illuminate\Support\Facades\Hash;
use App\Services\Admin\UserServices;

/**
 * Admin controller for managing users.
 */
class UserController extends Controller
{
    protected $userServices;

    /**
     * Initialize controller with user service dependency.
     */
    public function __construct(UserServices $userServices)
    {
        $this->userServices = $userServices;
    }

    /**
     * Get all users.
     */
    public function index()
    {
        $users = $this->userServices->getAllUsers();
        return response()->json([
            'users' => $users
        ], 200);
    }

    /**
     * Create a new user.
     */
    public function store(CreateUserRequest $request)
    {
        $user = $this->userServices->createUser($request->validated());
        return response()->json([
            'message' => 'User Created Successfully',
            'user' => $user
        ], 201);
    }

    /**
     * Get a specific user by ID.
     */
    public function show(string $id)
    {
        $result = $this->userServices->getUser($id);

        if ($result['status'] === 'not_found') {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }
        return response()->json([
            'user' => $result['user']
        ], 200);
    }

    /**
     * Update a specific user.
     */
    public function update(UpdateUserRequest $request, string $id)
    {
        $result = $this->userServices->updateUser($id, $request->validated());

        if ($result['status'] === 'not_found') {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        return response()->json([
            'message' => 'User Updated Successfully',
            'user' => $result['user']
        ], 200);
    }

    /**
     * Delete a specific user.
     */
    public function destroy(string $id)
    {
        $result = $this->userServices->deleteUser($id);

        if ($result['status'] === 'not_found') {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        return response()->json([
            'message' => 'User Deleted Successfully'
        ], 200);
    }
}

