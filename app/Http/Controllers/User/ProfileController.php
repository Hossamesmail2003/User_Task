<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\User\UpdateProfileRequest;
use App\Services\User\ProfileService;
use App\Http\Resources\UserResource;

/**
 * Handles user profile-related operations such as listing, updating, deleting, and showing user profiles.
 */
class ProfileController extends Controller
{
    /**
     * The profile service instance.
     *
     * @var ProfileService
     */
    protected $profileService;

    /**
     * Inject the ProfileService dependency.
     *
     * @param ProfileService $profileService
     */
    public function __construct(ProfileService $profileService)
    {
        $this->profileService = $profileService;
    }

    /**
     * Display a listing of all users.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index()
    {
        $users = $this->profileService->getallusers();

        // Return a resource collection of users
        return UserResource::collection($users);
    }

    /**
     * Update the specified user's profile.
     *
     * @param UpdateProfileRequest $request
     * @param int|null $user_id
     * @return \Illuminate\Http\JsonResponse|UserResource
     */
    public function update(UpdateProfileRequest $request, $user_id = null)
    {
        if ($user_id) {
            $result = $this->profileService->updateUser($user_id, $request->validated(), $request->user()->id);

            // Handle unauthorized update attempt
            if ($result['status'] === 'unauthorized') {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            // Handle user not found
            if ($result['status'] === 'not_found') {
                return response()->json(['message' => 'User not found'], 404);
            }
            // Return updated user resource
            return new UserResource($result['user']);
        }
        // Handle missing user ID
        return response()->json([
            'message' => 'Please provide a user ID to update.'
        ], 400);
    }

    /**
     * Delete the specified user's profile.
     *
     * @param Request $request
     * @param int|null $user_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete(Request $request, $user_id = null)
    {
        if ($user_id) {
            $result = $this->profileService->deleteUser($user_id, $request->user()->id);

            // Handle unauthorized delete attempt
            if ($result['status'] === 'unauthorized') {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            // Handle user not found
            if ($result['status'] === 'not_found') {
                return response()->json(['message' => 'User not found'], 404);
            }
            // Return success message
            return response()->json([
                'message' => 'User Deleted Successfully'
            ], 200);
        }
        // Handle missing user ID
        return response()->json([
            'message' => 'Please provide a user ID to delete.'
        ], 400);
    }

    /**
     * Display the specified user's profile.
     *
     * @param Request $request
     * @param int|null $user_id
     * @return \Illuminate\Http\JsonResponse|UserResource
     */
    public function show(Request $request, $user_id = null)
    {
        if ($user_id) {
            $result = $this->profileService->getUser($user_id);

            // Handle user not found
            if ($result['status'] === 'not_found') {
                return response()->json(['message' => 'User not found'], 404);
            }
            // Return user resource
            return new UserResource($result['user']);
        }
        // Handle missing user ID
        return response()->json([
            'message' => 'Please provide a user ID to show.'
        ], 400);
    }
}
