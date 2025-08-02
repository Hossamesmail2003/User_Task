<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for creating new users by admin.
 */
class CreateUserRequest extends FormRequest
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
            // Name field - required string with max 255 characters
            'name' => 'required|string|max:255',
            // Email field - required, unique, and valid email format
            'email' => 'required|string|email|max:255|unique:users',
            // Password field - required with confirmation and minimum 8 characters
            'password' => 'required|string|min:8|confirmed',
            // Role field - required and must be either admin or user
            'role' => 'required|string|in:admin,user',
        ];
    }
}

