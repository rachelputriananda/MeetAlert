@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Profil</h1>
            <p class="page-sub">Akun, sambungan Google Calendar, dan izin di perangkat ini.</p>
        </div>
    </div>

    <div class="profile">
        <section class="sheet sheet-pad profile-id" aria-label="Akun">
            <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
            <div>
                <p class="profile-name">{{ auth()->user()->name }}</p>
                <p class="profile-mail">{{ auth()->user()->email }}</p>
            </div>
        </section>

        <section class="sheet sheet-pad" aria-labelledby="googleTitle" data-google-status data-state="unknown">
            <div class="row-between">
                <h2 class="section-title" id="googleTitle">Google Calendar</h2>
                <span class="pill" data-google-status data-state="unknown" role="status">
                    <span class="gdot" aria-hidden="true"></span><span data-google-text>Memeriksa...</span>
                </span>
            </div>
            <p class="page-sub" data-google-reason>Memeriksa sambungan ke Google...</p>
            <div class="acts">
                @if (config('services.google.client_id'))
                    <a class="btn btn-primary" href="{{ route('google.redirect') }}">
                        <x-icon name="google-logo" :size="18" /> {{ auth()->user()->google_token ? 'Sambungkan ulang' : 'Sambungkan Google Calendar' }}
                    </a>
                @endif
                <button type="button" class="btn btn-quiet" id="googleRecheck"><x-icon name="arrows-clockwise" :size="18" /> <span>Periksa lagi</span></button>
            </div>
        </section>

        <section class="sheet sheet-pad" aria-labelledby="permTitle">
            <h2 class="section-title" id="permTitle">Izin di perangkat ini</h2>
            <ul class="perms">
                <li class="perm" id="profilePush" data-state="off">
                    <span class="perm-icon"><x-icon name="device-mobile" :size="22" /></span>
                    <span class="perm-body"><strong>Notifikasi HP</strong><span data-perm-text>Memeriksa...</span></span>
                    <button type="button" class="btn btn-primary btn-sm" hidden>Izinkan</button>
                    <span class="perm-ok"><x-icon name="check-circle" :size="22" /><span class="sr-only">Sudah diizinkan</span></span>
                </li>
                <li class="perm" id="profileSound" data-state="off">
                    <span class="perm-icon"><x-icon name="speaker-high" :size="22" /></span>
                    <span class="perm-body"><strong>Suara alarm</strong><span data-perm-text></span></span>
                    <a class="btn btn-quiet btn-sm" href="{{ route('notifications.index') }}">Atur</a>
                    <span class="perm-ok"><x-icon name="check-circle" :size="22" /><span class="sr-only">Sudah aktif</span></span>
                </li>
            </ul>
        </section>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger"><x-icon name="sign-out" :size="18" /> Keluar dari akun</button>
        </form>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const Push = window.MeetAlertPush, Sound = window.MeetAlertSound, Google = window.MeetAlertGoogle;

    const recheck = document.getElementById('googleRecheck');
    recheck.addEventListener('click', async function () {
        recheck.disabled = true;
        recheck.lastElementChild.textContent = 'Memeriksa...';
        await Google.refresh(true);
        recheck.disabled = false;
        recheck.lastElementChild.textContent = 'Periksa lagi';
    });

    const pushRow = document.getElementById('profilePush');
    const pushText = pushRow.querySelector('[data-perm-text]');
    const pushButton = pushRow.querySelector('button');

    async function paintPush() {
        const permission = Push.permission();
        let on = false;
        try { on = await Push.check(); } catch (error) { on = false; }
        pushRow.dataset.state = on ? 'on' : 'off';
        pushButton.hidden = on || permission === 'denied' || permission === 'unsupported';
        pushText.textContent = on ? 'Aktif. Pengingat masuk walau aplikasi ditutup.'
            : permission === 'denied' ? 'Diblokir. Buka pengaturan situs di browser, lalu izinkan Notifikasi.'
            : permission === 'unsupported' ? 'Belum didukung di sini. Di iPhone, pasang MeetAlert ke Layar Utama dulu.'
            : 'Belum aktif.';
    }

    pushButton.addEventListener('click', async function () {
        pushButton.disabled = true;
        try { await Push.enable(); } catch (error) { pushText.textContent = error.message; }
        pushButton.disabled = false;
        paintPush();
    });

    const soundRow = document.getElementById('profileSound');
    soundRow.dataset.state = Sound.enabled() ? 'on' : 'off';
    soundRow.querySelector('[data-perm-text]').textContent = Sound.enabled() ? 'Aktif di perangkat ini.' : 'Belum aktif. Pilih suara di halaman Alarm.';
    soundRow.querySelector('a').hidden = false;

    paintPush();
});
</script>
@endpush
