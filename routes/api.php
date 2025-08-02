<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\User\ProfileController;

// -----------------------------
// Public Authentication Routes
// -----------------------------

// Register a new user
Route::post('/register', [AuthController::class, 'register']);

// Login and receive an API token
Route::post('/login', [AuthController::class, 'login']);

// Logout the authenticated user (requires token)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// -----------------------------
// Protected Routes (Requires Authentication)
// -----------------------------
Route::middleware('auth:sanctum')->group(function () {

    // -----------------------------
    // Admin Routes (Requires 'CheckRole' middleware)
    // -----------------------------
    Route::prefix('admin')->group(function () {
        // RESTful API resource routes for user management
        Route::apiresource('users', UserController::class)->middleware('CheckRole');
    });

    // -----------------------------
    // User Profile Routes
    // -----------------------------

    // Get all users (for profile listing)
    Route::get('/user', [ProfileController::class, 'index']);

    // Update user profile by user ID (optional parameter)
    Route::put('/user/update/{user_id?}', [ProfileController::class, 'update']);

    // Delete user profile by user ID (optional parameter)
    Route::delete('/user/delete/{user_id?}', [ProfileController::class, 'delete']);

    // Show user profile by user ID (optional parameter)
    Route::get('/user/show/{user_id?}', [ProfileController::class, 'show']);
});