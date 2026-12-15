<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    // Menampilkan foto profil pengguna yang sedang login
    public function show(Request $request)
    {
        $user = $request->user();

        if (!$user->avatar_path || !Storage::disk('local')->exists($user->avatar_path)) {
            return response()->json([
                'message' => 'Foto profil belum tersedia.'
            ], 404);
        }

        return Storage::disk('local')->response(
            $user->avatar_path,
            null,
            ['Cache-Control' => 'private, max-age=604800']
        );
    }

    // Mengunggah atau mengganti foto profil
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [], [
            'photo' => 'foto',
        ]);

        $user = $request->user();
        $oldPhoto = $user->avatar_path;

        $file = $request->file('photo');
        $filename = $user->id . '-' . Str::random(8) . '.' . $file->extension();

        $path = $file->storeAs('avatars', $filename, 'local');

        $user->avatar_path = $path;
        $user->save();

        if ($oldPhoto) {
            Storage::disk('local')->delete($oldPhoto);
        }

        return response()->json([
            'message' => 'Foto profil berhasil diperbarui.',
            'avatar_url' => url('/api/profile/photo'),
        ]);
    }

    // Menghapus foto profil
    public function destroyPhoto(Request $request)
    {
        $user = $request->user();

        if ($user->avatar_path) {
            Storage::disk('local')->delete($user->avatar_path);

            $user->avatar_path = null;
            $user->save();
        }

        return response()->json([
            'message' => 'Foto profil berhasil dihapus.',
        ]);
    }
}
