<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for updating user profile information.
 * 
 * Handles validation for partial updates to user profile data including
 * name, email, and password fields with appropriate uniqueness checks.
 */
class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * @return bool Always returns true as authorization is handled elsewhere
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * 
     * Uses 'sometimes' rule to allow partial updates - only validates
     * fields that are present in the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Name field - optional but must be valid string if provided
            'name' => 'sometimes|required|string|max:255',
            
            // Email field - must be unique excluding current user's email
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,',
            
            // Password field - must be confirmed with password_confirmation
            'password' => 'sometimes|required|string|min:8|confirmed',
        ];
    }
}

