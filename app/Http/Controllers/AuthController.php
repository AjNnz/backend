<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController
{

    public function login (Request $request) {
        try {
            $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string|min:8',
        ]);

        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid Credentials.'],
            ], 401);
        }

        $user = Auth::user();

        info(['user' => $user]);

        $token = $user->createToken('auth_token')->plainTextToken;

        info(['token' => $token]);

        return response()->json([
            'message' => 'User logged in successfully',
            'token' => $token,
            
        ], 202);

        }
        catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
                ], 422);
        }
       
    }


    public function register (Request $request) {
        try {
            $validated = $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $validated['password'] = Hash::make($validated['password']);
       
        User::create($validated);

        return response()->json([
            'message' => 'User registered successfully',
            ]);

        }
        catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
                ], 422);
        }
       
    }

    public function simpleReset(Request $request)
{
    // 1. Validate the input
    $request->validate([
        'username' => 'required', // Assuming 'email' is your username field
        'password' => 'required|min:8|confirmed',
    ]);

    // 2. Find the user by username (using the 'email' column)
    $user = User::where('email', $request->username)->first();

    if (!$user) {
        return response()->json(['message' => 'Username not found.'], 404);
    }

    // 3. Update the password
    $user->password = Hash::make($request->password);
    $user->save();

    return response()->json(['message' => 'Password updated successfully!'], 200);
}
}