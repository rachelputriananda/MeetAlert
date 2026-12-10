<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // REGISTER FLUTTER
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        $token = $user->createToken('meetalert-flutter')->plainTextToken;

        return response()->json([
            'message' => 'Pendaftaran berhasil.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar_url' => $user->avatarUrl(),
                'is_admin' => $user->isAdmin(),
            ],
        ], 201);
    }

    // LOGIN FLUTTER
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Email atau password salah.',
            ], 401);
        }

        if ($user->disabled_at) {
            return response()->json([
                'message' => 'Akun Anda dinonaktifkan. Hubungi admin MeetAlert.',
            ], 403);
        }

        $token = $user->createToken('meetalert-flutter')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar_url' => $user->avatarUrl(),
                'is_admin' => $user->isAdmin(),
            ],
        ]);
    }

    // LOGOUT FLUTTER
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }

    // CEK AKUN LOGIN
    public function user(Request $request)
    {
        $user = $request->user();

        if ($user->disabled_at) {
            $user->currentAccessToken()->delete();

            return response()->json([
                'message' => 'Akun Anda dinonaktifkan. Hubungi admin MeetAlert.',
            ], 403);
        }

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar_url' => $user->avatarUrl(),
                'is_admin' => $user->isAdmin(),
            ],
        ]);
    }
}
