<?php

namespace App\Services\Admin;
use App\Models\User;

/**
 * Service class for admin user management operations.
 */
class UserServices{
    
    /**
     * Get paginated list of all users.
     */
    public function getAllUsers($perPage = 10)
    {
        return User::paginate($perPage);
    }
    
    /**
     * Create a new user with hashed password.
     */
    public function createUser($data)
    {
        if (isset($data['password'])) {
            $data['password'] = \Hash::make($data['password']);
        }
        return User::create($data);
    }
    
    /**
     * Get a specific user by ID.
     */
    public function getUser($id)
    {
        $user = User::find($id);
        if (!$user) {
            return ['status' => 'not_found'];
        }
        return ['status' => 'success', 'user' => $user];
    }
    
    /**
     * Update user data by ID.
     */
    public function updateUser($id, $data)
    {
        $user = User::find($id);
        if (!$user) {
            return ['status' => 'not_found'];
        }
        $user->fill($data);
        $user->save();
        return ['status' => 'success', 'user' => $user];
    }
    
    /**
     * Delete user by ID.
     */
    public function deleteUser($id)
    {
        $user = User::find($id);
        if (!$user) {
            return ['status' => 'not_found'];
        }
        $user->delete();
        return ['status' => 'success'];
    }
}
