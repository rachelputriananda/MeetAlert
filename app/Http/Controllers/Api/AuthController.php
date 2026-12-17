<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Google\Client as GoogleClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;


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

    // GOOGLE LOGIN FLUTTER
    public function googleLogin(Request $request)
    {
        $validated = $request->validate([
            'id_token' => 'required|string',
        ]);

        try {
            $clientId = config('services.google.client_id');

            if (!$clientId) {
                return response()->json([
                    'message' => 'Konfigurasi Google belum tersedia.',
                ], 500);
            }

            $client = new GoogleClient([
                'client_id' => $clientId,
            ]);

            $payload = $client->verifyIdToken($validated['id_token']);

            if (!$payload) {
                return response()->json([
                    'message' => 'Token Google tidak valid.',
                ], 401);
            }

            $email = strtolower(trim($payload['email'] ?? ''));

            $emailVerified = filter_var(
                $payload['email_verified'] ?? false,
                FILTER_VALIDATE_BOOLEAN
            );

            if (!$email || !$emailVerified) {
                return response()->json([
                    'message' => 'Email Google belum terverifikasi.',
                ], 401);
            }

            if (empty($payload['sub'])) {
                return response()->json([
                    'message' => 'Identitas akun Google tidak valid.',
                ], 401);
            }

            // Cari akun berdasarkan email Google yang sudah terverifikasi.
            $user = User::where('email', $email)->first();

            // Jika belum ada, buat akun MeetAlert baru.
            if (!$user) {
                $user = User::create([
                    'name' => $payload['name'] ?? $email,
                    'email' => $email,
                    'password' => Str::random(64),
                ]);
            }

            // Tolak akun yang dinonaktifkan.
            if ($user->disabled_at) {
                return response()->json([
                    'message' => 'Akun Anda dinonaktifkan. Hubungi admin MeetAlert.',
                ], 403);
            }

            // Google sudah memverifikasi alamat email ini.
            if (!$user->email_verified_at) {
                $user->email_verified_at = now();
                $user->save();
            }

            $token = $user->createToken('meetalert-flutter')->plainTextToken;

            return response()->json([
                'message' => 'Login Google berhasil.',
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar_url' => $user->avatarUrl(),
                    'is_admin' => $user->isAdmin(),
                ],
            ]);

        } catch (\Throwable $e) {
            Log::error('MeetAlert Google Login Error', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            report($e);

            return response()->json([
                'message' => 'Login Google gagal. Silakan coba lagi.',
            ], 500);
        }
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
