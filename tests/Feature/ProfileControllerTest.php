<?php
namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;

/**
 * Feature tests for the ProfileController.
 * 
 * This class contains tests to verify user profile endpoints,
 * ensuring correct data structure and authentication handling.
 */
class ProfileControllerTest extends TestCase
{
    /**
     * Test that the show user endpoint returns the correct user data structure.
     *
     * This test creates a user, authenticates the request using a Bearer token,
     * and asserts that the response contains the expected fields.
     *
     * @return void
     */
    public function test_show_user_returns_user_data()
    {
        // Create a test user using the factory
        $user = User::factory()->create();

        // Generate an API token for authentication
        $token = $user->createToken('auth_token')->plainTextToken;

        // Send a GET request to the show user endpoint with the Bearer token
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/user/show/' . $user->id);

        // Assert that the response status is 200 OK and contains the expected JSON structure
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'name',
                    'email',
                    'role',
                ]
            ]);
    }
}