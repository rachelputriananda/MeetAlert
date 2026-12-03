<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingNotification;
use App\Models\PasswordHelpRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use NotificationChannels\WebPush\PushSubscription;

class AdminController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $stats = [
            'users' => User::count(),
            'users_new' => User::where('created_at', '>=', now()->subDays(7))->count(),
            'disabled' => User::whereNotNull('disabled_at')->count(),
            'meetings' => Meeting::count(),
            'upcoming' => Meeting::where('meeting_date', '>=', $today)->where('status', '!=', 'completed')->count(),
            'google' => User::whereNotNull('google_token')->count(),
            'devices' => PushSubscription::count(),
            'sent_week' => MeetingNotification::whereNotNull('sent_at')->where('sent_at', '>=', now()->subDays(7))->count(),
        ];

        $recent = User::latest()->take(6)->get();
        $helpRequests = PasswordHelpRequest::with('user')->whereNull('resolved_at')->latest()->get();

        return view('admin.index', compact('stats', 'recent', 'helpRequests'));
    }

    public function users(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $filter = $request->query('filter');

        $users = User::query()
            ->withCount(['meetings', 'pushSubscriptions'])
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")))
            ->when($filter === 'admin', fn ($query) => $query->where('is_admin', true))
            ->when($filter === 'nonaktif', fn ($query) => $query->whereNotNull('disabled_at'))
            ->when($filter === 'google', fn ($query) => $query->whereNotNull('google_token'))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users', compact('users', 'q', 'filter'));
    }

    public function show(User $user)
    {
        $user->loadCount(['meetings', 'pushSubscriptions']);
        $meetings = Meeting::where('created_by', $user->id)
            ->orderByDesc('meeting_date')->orderByDesc('start_time')
            ->take(10)->get();

        $helpRequest = PasswordHelpRequest::where('user_id', $user->id)->whereNull('resolved_at')->latest()->first();

        return view('admin.user', compact('user', 'meetings', 'helpRequest'));
    }

    public function toggleAdmin(Request $request, User $user)
    {
        $this->guardSelf($request, $user);

        if ($user->isEnvAdmin()) {
            return back()->with('error', 'Admin ini diatur lewat ADMIN_EMAILS di server, tidak bisa dicabut dari sini.');
        }

        $user->is_admin = !$user->is_admin;
        $user->save();

        return back()->with('success', $user->is_admin ? "{$user->name} sekarang admin." : "Hak admin {$user->name} dicabut.");
    }

    public function toggleDisabled(Request $request, User $user)
    {
        $this->guardSelf($request, $user);

        $user->disabled_at = $user->disabled_at ? null : now();
        $user->save();

        return back()->with('success', $user->disabled_at ? "Akun {$user->name} dinonaktifkan." : "Akun {$user->name} aktif lagi.");
    }

    public function resetPassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->password = $validated['password'];
        $user->save();

        PasswordHelpRequest::where('user_id', $user->id)->whereNull('resolved_at')->update(['resolved_at' => now()]);

        return back()->with('success', "Password {$user->name} sudah diganti. Beri tahu pemiliknya lewat jalur pribadi.");
    }

    public function destroy(Request $request, User $user)
    {
        $this->guardSelf($request, $user);

        DB::transaction(function () use ($user) {
            // Langganan push memakai relasi morph tanpa foreign key, jadi dihapus manual.
            $user->pushSubscriptions()->delete();
            $user->delete(); // agenda dan riwayat pengingat ikut terhapus (cascade)
        });

        if ($user->avatar_path) {
            Storage::disk('local')->delete($user->avatar_path);
        }

        return redirect()->route('admin.users')->with('success', "Akun {$user->name} dan semua agendanya dihapus.");
    }

    public function dismissHelp(PasswordHelpRequest $helpRequest)
    {
        $helpRequest->update(['resolved_at' => now()]);

        return back()->with('success', 'Permintaan lupa sandi ditutup.');
    }

    // Admin tidak boleh mencabut hak, menonaktifkan, atau menghapus akunnya sendiri.
    private function guardSelf(Request $request, User $user): void
    {
        abort_if($request->user()->is($user), 403, 'Tidak bisa mengubah akun sendiri dari sini.');
    }
}
