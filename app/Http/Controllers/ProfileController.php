<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    // Foto profil disimpan di disk privat (volume storage) dan hanya disajikan ke pengguna yang login.
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [], ['photo' => 'foto']);

        $user = Auth::user();
        $old = $user->avatar_path;

        $user->avatar_path = $request->file('photo')->storeAs(
            'avatars',
            $user->id . '-' . Str::random(8) . '.' . $request->file('photo')->extension(),
            'local'
        );
        $user->save();

        if ($old) {
            Storage::disk('local')->delete($old);
        }

        return redirect()->route('profile')->with('success', 'Foto profil diperbarui.');
    }

    public function destroyPhoto()
    {
        $user = Auth::user();

        if ($user->avatar_path) {
            Storage::disk('local')->delete($user->avatar_path);
            $user->avatar_path = null;
            $user->save();
        }

        return redirect()->route('profile')->with('success', 'Foto profil dihapus.');
    }

    public function photo(User $user)
    {
        abort_unless(Auth::id() === $user->id || Auth::user()->isAdmin(), 404);
        abort_unless($user->avatar_path && Storage::disk('local')->exists($user->avatar_path), 404);

        return Storage::disk('local')->response($user->avatar_path, null, [
            'Cache-Control' => 'private, max-age=604800',
        ]);
    }
}
