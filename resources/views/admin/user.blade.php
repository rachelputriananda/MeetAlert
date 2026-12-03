@extends('layouts.app')

@section('title', $user->name)

@php
    $self = auth()->user()->is($user);
@endphp

@section('content')
    <a class="btn btn-quiet btn-sm admin-back" href="{{ route('admin.users') }}"><x-icon name="arrow-left" :size="16" /> Semua pengguna</a>

    <section class="sheet sheet-pad admin-user-head">
        @include('partials.avatar', ['size' => 64, 'avatarUser' => $user])
        <div class="admin-user-id">
            <h1 class="page-title">{{ $user->name }}</h1>
            <p class="profile-mail">{{ $user->email }}</p>
            <span class="user-tags">@include('admin._badges')</span>
        </div>
    </section>

    <dl class="stat-grid admin-facts">
        <div class="sheet stat"><dt class="stat-label">Agenda</dt><dd class="stat-value num">{{ $user->meetings_count }}</dd></div>
        <div class="sheet stat"><dt class="stat-label">HP berlangganan</dt><dd class="stat-value num">{{ $user->push_subscriptions_count }}</dd></div>
        <div class="sheet stat"><dt class="stat-label">Terdaftar</dt><dd class="stat-value stat-value-sm">{{ $user->created_at?->translatedFormat('d M Y') }}</dd></div>
        <div class="sheet stat"><dt class="stat-label">Google Calendar</dt><dd class="stat-value stat-value-sm">{{ $user->google_token ? 'Tersambung' : 'Belum' }}</dd></div>
    </dl>

    <div class="settings" style="margin-top: 16px;">
        <section class="sheet sheet-pad" aria-labelledby="actTitle">
            <h2 class="section-title" id="actTitle">Tindakan</h2>
            @if ($self)
                <p class="page-sub">Ini akun Anda sendiri. Hak admin, status, dan penghapusan akun sendiri tidak bisa diubah dari sini.</p>
            @else
                <div class="admin-actions">
                    <form method="POST" action="{{ route('admin.users.admin', $user) }}"
                          data-confirm="{{ $user->is_admin ? 'Cabut hak admin?' : 'Jadikan admin?' }}"
                          data-confirm-text="{{ $user->is_admin ? $user->name . ' tidak bisa membuka halaman admin lagi.' : $user->name . ' bisa melihat dan mengelola semua akun.' }}"
                          data-confirm-ok="{{ $user->is_admin ? 'Cabut' : 'Jadikan admin' }}" data-confirm-busy="Menyimpan..." data-confirm-icon="shield">
                        @csrf
                        <button type="submit" class="btn btn-quiet btn-block" @disabled($user->isEnvAdmin())>
                            <x-icon name="shield-check" :size="18" /> {{ $user->isAdmin() ? 'Cabut hak admin' : 'Jadikan admin' }}
                        </button>
                    </form>
                    @if ($user->isEnvAdmin())<p class="hint">Admin ini diatur lewat ADMIN_EMAILS di server.</p>@endif

                    <form method="POST" action="{{ route('admin.users.status', $user) }}"
                          data-confirm="{{ $user->disabled_at ? 'Aktifkan akun?' : 'Nonaktifkan akun?' }}"
                          data-confirm-text="{{ $user->disabled_at ? $user->name . ' bisa masuk lagi.' : $user->name . ' langsung keluar dan tidak bisa masuk sampai diaktifkan lagi.' }}"
                          data-confirm-ok="{{ $user->disabled_at ? 'Aktifkan' : 'Nonaktifkan' }}" data-confirm-busy="Menyimpan..." data-confirm-icon="shield">
                        @csrf
                        <button type="submit" class="btn btn-quiet btn-block"><x-icon name="prohibit" :size="18" /> {{ $user->disabled_at ? 'Aktifkan akun' : 'Nonaktifkan akun' }}</button>
                    </form>

                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                          data-confirm="Hapus akun {{ $user->name }}?"
                          data-confirm-text="Akun, semua agenda, dan riwayat pengingatnya dihapus permanen. Tindakan ini tidak bisa dibatalkan."
                          data-confirm-ok="Hapus permanen" data-confirm-busy="Menghapus..." data-confirm-icon="trash">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-block"><x-icon name="trash" :size="18" /> Hapus akun</button>
                    </form>
                </div>
            @endif
        </section>

        <section class="sheet sheet-pad" aria-labelledby="pwTitle">
            <h2 class="section-title" id="pwTitle">Ganti password</h2>
            @if ($helpRequest)
                <p class="status-line"><x-icon name="key" :size="18" /><span>Pengguna ini minta dibuatkan password baru {{ $helpRequest->created_at->diffForHumans() }}.</span></p>
            @endif
            <p class="page-sub">Untuk pengguna yang lupa password. Sampaikan password baru lewat jalur pribadi.</p>
            <form class="form" method="POST" action="{{ route('admin.users.password', $user) }}" style="margin-top: 14px;" data-confirm="Ganti password {{ $user->name }}?" data-confirm-text="Password lama tidak berlaku lagi." data-confirm-ok="Ganti" data-confirm-busy="Menyimpan..." data-confirm-icon="shield">
                @csrf
                <div class="field">
                    <label for="password">Password baru</label>
                    @include('partials.password', ['id' => 'password', 'name' => 'password', 'autocomplete' => 'new-password', 'minlength' => 8, 'placeholder' => 'Minimal 8 karakter'])
                    @error('password')<p class="error"><x-icon name="warning-circle" :size="16" />{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="password_confirmation">Ulangi password</label>
                    @include('partials.password', ['id' => 'password_confirmation', 'name' => 'password_confirmation', 'autocomplete' => 'new-password'])
                </div>
                <button type="submit" class="btn btn-primary"><x-icon name="key" :size="18" /> Simpan password</button>
            </form>
        </section>
    </div>

    <section class="sheet" aria-labelledby="agTitle" style="margin-top: 16px;">
        <h2 class="section-title admin-section-head" id="agTitle">Agenda terbaru</h2>
        @if ($meetings->isEmpty())
            <div class="empty"><strong>Belum ada agenda.</strong></div>
        @else
            <ul class="user-list">
                @foreach ($meetings as $meeting)
                    <li class="user-row user-row-static">
                        <span class="user-main">
                            <span class="user-name">{{ $meeting->title }}</span>
                            <span class="user-mail num">{{ \Carbon\Carbon::parse($meeting->meeting_date)->translatedFormat('d M Y') }} · {{ substr($meeting->start_time, 0, 5) }}</span>
                        </span>
                        <span class="user-meta"><span>{{ $meeting->status === 'completed' ? 'Selesai' : 'Terjadwal' }}</span></span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
