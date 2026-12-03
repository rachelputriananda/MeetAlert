<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - MeetAlert</title>
    <link rel="icon" href="/favicon.ico">
    <link rel="stylesheet" href="/css/meetalert.css?v=19">
    @include('partials.pwa')
</head>
@php
    $nav = [
        ['route' => 'dashboard', 'match' => 'dashboard', 'label' => 'Hari ini', 'icon' => 'notebook'],
        ['route' => 'meetings.index', 'match' => 'meetings.index', 'label' => 'Kegiatan', 'icon' => 'list-checks'],
        ['route' => 'notifications.index', 'match' => 'notifications.*', 'label' => 'Alarm', 'icon' => 'bell'],
    ];
    $current = fn ($pattern) => request()->routeIs($pattern) ? 'page' : 'false';
@endphp
<body data-check-alarm="{{ route('notifications.checkAlarm') }}"
      data-google-status="{{ route('google.status') }}"
      data-push-store="{{ route('push-subscriptions.store') }}"
      data-vapid="{{ config('webpush.vapid.public_key') }}"
      data-user="{{ auth()->id() }}"
      data-has-google="{{ auth()->user()->google_token ? '1' : '0' }}"
      data-google-ready="{{ config('services.google.client_id') ? '1' : '0' }}">
    <a class="skip-link" href="#main">Langsung ke isi</a>

    <div class="app">
        <aside class="cover rail" aria-label="Navigasi utama">
            <a class="brand" href="{{ route('dashboard') }}">
                <img src="/icons/icon-192.png" alt="" width="34" height="34">
                MeetAlert
            </a>

            <nav class="rail-nav">
                <a class="rail-link rail-write" href="{{ route('meetings.create') }}" aria-current="{{ $current('meetings.create') }}">
                    <x-icon name="plus" /> Tulis agenda
                </a>
                @foreach ($nav as $item)
                    <a class="rail-link" href="{{ route($item['route']) }}" aria-current="{{ $current($item['match']) }}">
                        <x-icon :name="$item['icon']" /> {{ $item['label'] === 'Alarm' ? 'Alarm & notifikasi' : $item['label'] }}
                    </a>
                @endforeach
                @if (auth()->user()->isAdmin())
                    <a class="rail-link" href="{{ route('admin.index') }}" aria-current="{{ $current('admin.*') }}"><x-icon name="shield-check" /> Admin</a>
                @endif
            </nav>

            <div class="rail-foot">
                <a class="rail-link rail-profile" href="{{ route('profile') }}" aria-current="{{ $current('profile') }}">
                    @include('partials.avatar', ['size' => 34])
                    <span class="rail-profile-text">
                        <span class="rail-profile-name">{{ auth()->user()->name }}</span>
                        <span class="gstatus" data-google-status data-state="unknown">
                            <span class="gdot" aria-hidden="true"></span>Google: <span data-google-text>Memeriksa...</span>
                        </span>
                    </span>
                </a>
                <form method="POST" action="{{ route('logout') }}" data-confirm="Keluar dari akun?" data-confirm-text="Anda perlu masuk lagi untuk melihat agenda dan menerima alarm di perangkat ini." data-confirm-ok="Keluar" data-confirm-busy="Keluar..." data-confirm-icon="logout">
                    @csrf
                    <button type="submit" class="rail-link"><x-icon name="sign-out" /> Keluar</button>
                </form>
            </div>
        </aside>

        <div>
            <header class="cover topbar">
                <a class="brand" href="{{ route('dashboard') }}">
                    <img src="/icons/icon-192.png" alt="" width="34" height="34">
                    MeetAlert
                </a>
            </header>

            <main id="main" class="page" tabindex="-1">
                @if (session('success'))
                    <div class="flash" role="status"><x-icon name="check-circle" /> <span>{{ session('success') }}</span></div>
                @endif
                @if (session('error'))
                    <div class="flash flash-error" role="alert"><x-icon name="warning-circle" /> <span>{{ session('error') }}</span></div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <nav class="tabbar" aria-label="Navigasi utama">
        <a class="tab" href="{{ route('dashboard') }}" aria-current="{{ $current('dashboard') }}"><x-icon name="notebook" :size="22" />Hari ini</a>
        <a class="tab" href="{{ route('meetings.index') }}" aria-current="{{ $current('meetings.index') }}"><x-icon name="list-checks" :size="22" />Kegiatan</a>
        <a class="tab-write" href="{{ route('meetings.create') }}" aria-label="Tulis agenda"><x-icon name="plus" :size="26" /></a>
        <a class="tab" href="{{ route('notifications.index') }}" aria-current="{{ $current('notifications.*') }}"><x-icon name="bell" :size="22" />Alarm</a>
        <a class="tab tab-profile" href="{{ route('profile') }}" aria-current="{{ $current('profile') }}">
            <span class="tab-avatar">
                @if (auth()->user()->avatarUrl())
                    @include('partials.avatar', ['size' => 28, 'class' => 'tab-photo'])
                @else
                    <x-icon name="user-circle" :size="22" />
                @endif
                <span class="gdot" data-google-status data-state="unknown" aria-hidden="true"></span>
            </span>Profil
        </a>
    </nav>

    <div class="ringing" id="ringing" role="alertdialog" aria-labelledby="ringingTitle" aria-describedby="ringingMsg" hidden>
        <div class="ringing-bell"><x-icon name="bell-ringing" :size="28" /></div>
        <p class="ringing-title" id="ringingTitle">Waktunya agenda</p>
        <p class="ringing-msg" id="ringingMsg" data-ringing-msg></p>
        <div class="ringing-acts">
            <button type="button" class="btn btn-light" data-ringing-stop><x-icon name="bell-slash" /> Matikan</button>
            <button type="button" class="btn btn-ghost" data-ringing-snooze><x-icon name="alarm" /> Tunda 5 menit</button>
        </div>
    </div>

    @unless (request()->routeIs('profile', 'notifications.*'))
        <dialog class="welcome" id="welcome" aria-labelledby="welcomeTitle">
            <div data-step="google" hidden>
                <div class="welcome-icon"><x-icon name="google-logo" :size="28" /></div>
                <h2 class="welcome-title" id="welcomeTitle">Sambungkan dengan Google Calendar Anda?</h2>
                <p class="welcome-text">Agenda yang Anda tulis di MeetAlert ikut tersimpan di Google Calendar, jadi tetap terlihat di kalender HP dan laptop. Bisa diatur kapan saja dari Profil.</p>
                <div class="welcome-acts">
                    <a class="btn btn-primary" href="{{ route('google.redirect') }}" data-google-connect><x-icon name="google-logo" :size="18" /> Sambungkan</a>
                    <button type="button" class="btn btn-quiet" data-google-later>Nanti saja</button>
                </div>
            </div>
            <div data-step="perms" hidden>
                <h2 class="welcome-title">Izinkan MeetAlert membangunkan Anda</h2>
                <p class="welcome-text">Dua izin ini dipakai untuk alarm agenda di perangkat ini.</p>
                <ul class="perms">
                    <li class="perm" data-perm="push" data-state="off">
                        <span class="perm-icon"><x-icon name="device-mobile" :size="22" /></span>
                        <span class="perm-body"><strong>Notifikasi HP</strong><span data-perm-text></span></span>
                        <button type="button" class="btn btn-primary btn-sm">Izinkan</button>
                        <span class="perm-ok"><x-icon name="check-circle" :size="22" /><span class="sr-only">Sudah diizinkan</span></span>
                    </li>
                    <li class="perm" data-perm="sound" data-state="off">
                        <span class="perm-icon"><x-icon name="speaker-high" :size="22" /></span>
                        <span class="perm-body"><strong>Suara alarm</strong><span data-perm-text></span></span>
                        <button type="button" class="btn btn-primary btn-sm">Aktifkan</button>
                        <span class="perm-ok"><x-icon name="check-circle" :size="22" /><span class="sr-only">Sudah aktif</span></span>
                    </li>
                </ul>
                <div class="welcome-acts">
                    <button type="button" class="btn btn-quiet" data-perms-done>Selesai</button>
                </div>
            </div>
        </dialog>
    @endunless

    <dialog class="confirm" id="confirmDialog" aria-labelledby="confirmTitle" aria-describedby="confirmText">
        <div class="confirm-icon">
            <span data-confirm-icon="trash"><x-icon name="trash" :size="24" /></span>
            <span data-confirm-icon="logout" hidden><x-icon name="sign-out" :size="24" /></span>
            <span data-confirm-icon="shield" hidden><x-icon name="shield-check" :size="24" /></span>
        </div>
        <h2 class="welcome-title" id="confirmTitle"></h2>
        <p class="welcome-text" id="confirmText"></p>
        <div class="welcome-acts">
            <button type="button" class="btn btn-quiet" data-confirm-cancel>Batal</button>
            <button type="button" class="btn btn-danger-solid" data-confirm-ok></button>
        </div>
    </dialog>

    <script src="/js/meetalert.js?v=8" defer></script>
    @stack('scripts')
</body>
</html>
