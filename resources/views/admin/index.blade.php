@extends('layouts.app')

@section('title', 'Admin')

@php
    $cards = [
        ['label' => 'Pengguna', 'value' => $stats['users'], 'note' => '+' . $stats['users_new'] . ' dalam 7 hari'],
        ['label' => 'Agenda', 'value' => $stats['meetings'], 'note' => $stats['upcoming'] . ' akan datang'],
        ['label' => 'Google Calendar', 'value' => $stats['google'], 'note' => 'pengguna tersambung'],
        ['label' => 'HP berlangganan', 'value' => $stats['devices'], 'note' => 'perangkat notifikasi'],
        ['label' => 'Pengingat terkirim', 'value' => $stats['sent_week'], 'note' => '7 hari terakhir'],
        ['label' => 'Akun nonaktif', 'value' => $stats['disabled'], 'note' => 'tidak bisa masuk'],
    ];
@endphp

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Admin</h1>
            <p class="page-sub">Pantau pemakaian MeetAlert dan kelola akun pengguna.</p>
        </div>
    </div>

    @include('admin._tabs')

    @if ($helpRequests->isNotEmpty())
        <section class="sheet admin-help" aria-labelledby="helpTitle">
            <h2 class="section-title admin-section-head" id="helpTitle"><x-icon name="key" :size="20" /> Permintaan lupa sandi ({{ $helpRequests->count() }})</h2>
            <ul class="user-list">
                @foreach ($helpRequests as $help)
                    <li class="user-row user-row-help">
                        <span class="user-main">
                            <span class="user-name">{{ $help->user->name }}</span>
                            <span class="user-mail">{{ $help->user->email }} · {{ $help->created_at->diffForHumans() }}</span>
                        </span>
                        <span class="help-acts">
                            <a class="btn btn-primary btn-sm" href="{{ route('admin.users.show', $help->user) }}#pwTitle">Buat password</a>
                            <form method="POST" action="{{ route('admin.help.dismiss', $help) }}">
                                @csrf
                                <button type="submit" class="btn btn-quiet btn-sm">Tutup</button>
                            </form>
                        </span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <div class="stat-grid">
        @foreach ($cards as $card)
            <div class="sheet stat">
                <span class="stat-label">{{ $card['label'] }}</span>
                <span class="stat-value num">{{ number_format($card['value'], 0, ',', '.') }}</span>
                <span class="stat-note">{{ $card['note'] }}</span>
            </div>
        @endforeach
    </div>

    <section class="sheet" aria-labelledby="recentTitle" style="margin-top: 16px;">
        <div class="row-between admin-section-head">
            <h2 class="section-title" id="recentTitle">Pendaftar terbaru</h2>
            <a class="btn btn-quiet btn-sm" href="{{ route('admin.users') }}">Semua pengguna</a>
        </div>
        @include('admin._list', ['users' => $recent])
    </section>
@endsection
