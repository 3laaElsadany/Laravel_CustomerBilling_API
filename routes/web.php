<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;



Route::get('setup', function () {
    $data = [
        'name' => 'Admin',
        'email' => 'admin@admin.com',
        'password' => 'password',
    ];

    $user = User::where('email', $data['email'])->first();

    if (!$user) {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }

    if (!Auth::attempt(['email' => $data['email'], 'password' => $data['password']])) {
        return response()->json(['message' => 'Login failed.'], 401);
    }

    $user = Auth::user();

    $adminToken = $user->createToken('admin-token')->plainTextToken;

    return response()->json([
        'message' => 'Admin setup completed successfully.',
        'user' => $user,
        'token' => $adminToken
    ]);
});
