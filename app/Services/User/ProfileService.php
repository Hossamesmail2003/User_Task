<?php

namespace App\Services\User;

use App\Models\User;

/**
 * Service class for handling user profile operations.
 * 
 * Provides methods for retrieving, updating, deleting, and showing user profiles.
 */
class ProfileService
{
    /**
     * Retrieve a paginated list of all users.
     *
     * @param int $perPage Number of users per page for pagination.
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getallusers($perPage = 10)
    {
        return User::paginate($perPage);
    }

    /**
     * Update the specified user's profile.
     *
     * @param int $user_id The ID of the user to update.
     * @param array $data The validated data to update the user with.
     * @param int $authUserId The ID of the authenticated user performing the update.
     * @return array Status and updated user model or error status.
     */
    public function updateUser($user_id, $data, $authUserId)
    {
        // Ensure the authenticated user is updating their own profile
        if ($authUserId != $user_id) {
            return ['status' => 'unauthorized'];
        }

        // Find the user by ID
        $user = User::find($user_id);
        if (!$user) {
            return ['status' => 'not_found'];
        }

        // Update user with validated data
        $user->fill($data);
        $user->save();

        return ['status' => 'success', 'user' => $user];
    }

    /**
     * Delete the specified user's profile.
     *
     * @param int $user_id The ID of the user to delete.
     * @param int $authUserId The ID of the authenticated user performing the deletion.
     * @return array Status of the deletion or error status.
     */
    public function deleteUser($user_id, $authUserId)
    {
        // Ensure the authenticated user is deleting their own profile
        if ($authUserId != $user_id) {
            return ['status' => 'unauthorized'];
        }

        // Find the user by ID
        $user = User::find($user_id);
        if (!$user) {
            return ['status' => 'not_found'];
        }

        // Delete the user
        $user->delete();
        return ['status' => 'success'];
    }

    /**
     * Retrieve the specified user's profile.
     *
     * @param int $user_id The ID of the user to retrieve.
     * @return array Status and user model or error status.
     */
    public function getUser($user_id)
    {
        // Find the user by ID
        $user = User::find($user_id);
        if (!$user) {
            return ['status' => 'not_found'];
        }
        return ['status' => 'success', 'user' => $user];
    }
}