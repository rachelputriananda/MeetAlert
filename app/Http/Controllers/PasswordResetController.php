<?php

namespace App\Http\Controllers;

use App\Models\PasswordHelpRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class PasswordResetController extends Controller
{
    // Email reset hanya bisa dikirim bila server sudah punya pengirim email (bukan mailer "log"/"array").
    public static function mailReady(): bool
    {
        return !in_array(config('mail.default'), ['log', 'array'], true);
    }

    public function request()
    {
        return view('auth.lupa', ['mailReady' => self::mailReady()]);
    }

    public function send(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        if (!self::mailReady()) {
            // Tanpa email: catat permintaan untuk admin, sekali per pengguna selama belum ditangani.
            $user = User::where('email', $request->input('email'))->first();
            if ($user && !$user->disabled_at) {
                PasswordHelpRequest::firstOrCreate(['user_id' => $user->id, 'resolved_at' => null]);
            }

            return back()->with('success', 'Permintaan terkirim ke admin MeetAlert. Bila email itu terdaftar, admin akan membuatkan password baru dan menyampaikannya kepada Anda.');
        }

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_THROTTLED) {
            return back()->withInput()->withErrors(['email' => 'Tunggu sebentar sebelum meminta tautan lagi.']);
        }

        // Pesan sama untuk email terdaftar atau tidak, supaya daftar akun tidak bisa ditebak.
        return back()->with('success', 'Bila email itu terdaftar, tautan untuk membuat password baru sudah dikirim. Periksa kotak masuk atau folder spam.');
    }

    public function edit(Request $request, string $token)
    {
        return view('auth.reset', ['token' => $token, 'email' => (string) $request->query('email')]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, string $password) {
                $user->password = $password;
                $user->setRememberToken(\Illuminate\Support\Str::random(60));
                $user->save();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Tautan tidak berlaku atau sudah kedaluwarsa. Minta tautan baru.']);
        }

        return redirect()->route('login')->with('success', 'Password baru tersimpan. Silakan masuk.');
    }
}
