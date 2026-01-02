<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Enums\UserRole;
use Laravel\Sanctum\HasApiTokens;

class UserController extends Controller
{
    
    public function signUp(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:user', // Note 'user' table name
        'password' => 'required|string|min:8',
        'role' => 'required|in:'.implode(',', UserRole::values())
    ]);

    try {
        $user = User::create([
            'NAME' => $validated['name'], // Uppercase to match your schema
            'EMAIL' => $validated['email'], // Uppercase
            'PASSWORD' => Hash::make($validated['password']), // Uppercase
            'ROLE' => $validated['role'] // Uppercase
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully',
            'user' => $user,
            'redirect_to' => $this->getRedirectPath($user->ROLE)
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Registration failed',
            'error' => $e->getMessage()
        ], 500);
    }
}

private function getRedirectPath($role)
{
    return match($role) {
        UserRole::ADMIN->value => '/admin/dashboard',
        UserRole::MANAGER->value => '/manager/dashboard',
        UserRole::EMPLOYEE->value => '/employee/dashboard',
        UserRole::CLIENT->value => '/client/dashboard',
        default => '/'
    };
}
public function signIn(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'role' => 'sometimes|string'
    ]);

    // Debugging: Log the incoming request
    \Log::debug('Login attempt', [
        'email' => $credentials['email'],
        'role' => $credentials['role'] ?? null
    ]);

    if (!Auth::attempt($credentials)) {
        \Log::warning('Failed login attempt', ['email' => $credentials['email']]);
        return response()->json([
            'message' => 'Invalid credentials',
            'errors' => [
                'email' => ['These credentials do not match our records.']
            ]
        ], 401);
    }

    $user = Auth::user();
    $token = $user->createToken('auth-token')->plainTextToken;

    return response()->json([
        'access_token' => $token,
        'token_type' => 'Bearer',
        'user' => $user->only(['id', 'name', 'email', 'ROLE']),
        'role' => $user->ROLE
    ]);
}
}