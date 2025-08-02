<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for updating user data by admin.
 */
class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Name field - optional but must be valid string if provided
            'name' => 'sometimes|required|string|max:255',
            // Email field - must be unique excluding current user
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,',
            // Password field - must be confirmed if provided
            'password' => 'sometimes|required|string|min:8|confirmed',
            // Role field - must be admin or user
            'role' => 'sometimes|required|string|in:admin,user',
        ];
    }
}

