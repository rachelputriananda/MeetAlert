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
            <form class="avatar-edit" method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data" id="photoForm">
                @csrf
                @include('partials.avatar', ['size' => 72])
                <input class="sr-only" type="file" id="photoInput" name="photo" accept="image/jpeg,image/png,image/webp">
                <label class="avatar-pencil" for="photoInput" aria-label="{{ auth()->user()->avatar_path ? 'Ganti foto profil' : 'Pasang foto profil' }}"><x-icon name="pencil-simple" :size="16" /></label>
            </form>
            <div class="profile-id-text">
                <p class="profile-name">{{ auth()->user()->name }}</p>
                <p class="profile-mail">{{ auth()->user()->email }}</p>
                @if (auth()->user()->avatar_path)
                    <div class="profile-photo-acts">
                        <form method="POST" action="{{ route('profile.photo.destroy') }}"
                              data-confirm="Hapus foto profil?" data-confirm-text="Foto diganti kembali dengan inisial nama Anda." data-confirm-ok="Hapus">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-quiet btn-sm"><x-icon name="trash" :size="16" /> Hapus foto</button>
                        </form>
                    </div>
                @endif
                @error('photo')<p class="error" style="margin-top: 8px; color: var(--danger); font-weight: 600; font-size: 14px;">{{ $message }}</p>@enderror
            </div>
        </section>

        @if (auth()->user()->isAdmin())
            <a class="sheet sheet-pad admin-entry" href="{{ route('admin.index') }}">
                <span class="perm-icon"><x-icon name="shield-check" :size="22" /></span>
                <span class="perm-body"><strong>Admin</strong><span>Kelola pengguna dan pantau pemakaian.</span></span>
                <x-icon name="caret-right" :size="18" />
            </a>
        @endif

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

        <form method="POST" action="{{ route('logout') }}" data-confirm="Keluar dari akun?" data-confirm-text="Anda perlu masuk lagi untuk melihat agenda dan menerima alarm di perangkat ini." data-confirm-ok="Keluar" data-confirm-busy="Keluar..." data-confirm-icon="logout">
            @csrf
            <button type="submit" class="btn btn-danger"><x-icon name="sign-out" :size="18" /> Keluar dari akun</button>
        </form>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Foto profil: diperkecil di perangkat (maks. 512px, JPEG) lalu langsung dikirim.
    const photoInput = document.getElementById('photoInput');
    photoInput.addEventListener('change', async function () {
        const file = photoInput.files[0];
        if (!file) return;
        document.getElementById('photoForm').classList.add('is-uploading');
        try {
            const bitmap = await createImageBitmap(file);
            const scale = Math.min(1, 512 / Math.max(bitmap.width, bitmap.height));
            const canvas = document.createElement('canvas');
            canvas.width = Math.round(bitmap.width * scale);
            canvas.height = Math.round(bitmap.height * scale);
            canvas.getContext('2d').drawImage(bitmap, 0, 0, canvas.width, canvas.height);
            const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.86));
            const transfer = new DataTransfer();
            transfer.items.add(new File([blob], 'foto.jpg', { type: 'image/jpeg' }));
            photoInput.files = transfer.files;
        } catch (error) {
            // Browser lama: kirim berkas asli, server tetap membatasi 4 MB.
        }
        document.getElementById('photoForm').submit();
    });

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
