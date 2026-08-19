<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
   public function register(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
        'role' => 'required|in:admin,employee',
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role' => $validated['role'],
    ]);

    $token = $user->createToken('auth-token')->plainTextToken;

    return response()->json([
        'status' => true,
        'message' => 'Registration successful',
        'data' => [
            'user' => $user,
            'token' => $token,
        ]
    ], 201);
}

public function login(Request $request)
    {
       $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    // User exist nahi karta
    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid email or password'
        ], 401);
    }

    // Already inactive
    if ($user->status === 'inactive') {
        return response()->json([
            'status' => false,
            'message' => 'Your account is inactive. Please contact admin.'
        ], 403);
    }

    // Sirf admin login kare
    if ($user->role !== 'admin') {
        return response()->json([
            'status' => false,
            'message' => 'Only admin can login'
        ], 403);
    }

    // Wrong password
    if (!Hash::check($request->password, $user->password)) {

        $user->increment('login_attempts');

        if ($user->login_attempts >= 3) {

            $user->update([
                'status' => 'inactive'
            ]);

            return response()->json([
                'status' => false,
                'message' => '3 wrong password attempts. Your account has been inactive.'
            ], 403);
        }

        $remaining = 3 - $user->login_attempts;

        return response()->json([
            'status' => false,
            'message' => "Invalid password. {$remaining} attempts remaining."
        ], 401);
    }

    // Correct password
    $user->update([
        'login_attempts' => 0
    ]);

    $token = $user->createToken('admin-token')
                  ->plainTextToken;

    return response()->json([
        'status' => true,
        'message' => 'Login successful',
        'token' => $token,
        'user' => $user
    ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logout successful'
        ]);
    }
}
