@extends('layouts.app')

@section('title', 'Alarm & notifikasi')

@php
    $sounds = [
        'klasik' => 'Alarm klasik',
        'dingdong' => 'Ding-dong kantor',
        'marimba' => 'Marimba',
        'gamelan' => 'Gamelan',
        'kotakmusik' => 'Kotak musik',
        'kicau' => 'Kicau pagi',
        'denting' => 'Denting',
        'lembut' => 'Lembut',
        'sonar' => 'Sonar',
        'radar' => 'Radar',
        'digital' => 'Digital',
    ];
    $fmt = fn ($t) => \Carbon\Carbon::parse($t)->format('d-m-Y H.i');
@endphp

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Alarm &amp; notifikasi</h1>
            <p class="page-sub">Atur cara MeetAlert membangunkan Anda di perangkat ini.</p>
        </div>
    </div>

    <div class="settings">
        <section class="sheet sheet-pad" aria-labelledby="soundTitle">
            <h2 class="section-title" id="soundTitle">Suara alarm</h2>
            <p class="page-sub">Berbunyi selama halaman MeetAlert terbuka. Ketuk suara untuk mendengarkan contohnya.</p>

            <div class="sound-list" role="radiogroup" aria-labelledby="soundTitle">
                @foreach ($sounds as $value => $label)
                    <div class="sound">
                        <label><input type="radio" name="sound" value="{{ $value }}"> {{ $label }}</label>
                        <button type="button" class="btn btn-icon" data-preview="{{ $value }}" data-label="{{ $label }}" aria-label="Dengarkan {{ $label }}" aria-pressed="false"><span data-icon-play><x-icon name="play" /></span><span data-icon-pause hidden><x-icon name="pause" /></span></button>
                    </div>
                @endforeach
            </div>

            <button type="button" class="btn btn-primary" id="soundButton"><x-icon name="speaker-high" /> <span>Aktifkan suara di perangkat ini</span></button>
            <p class="status-line" id="soundStatus" aria-live="polite"><x-icon name="warning-circle" :size="18" /><span>Suara alarm belum aktif.</span></p>
        </section>

        <section class="sheet sheet-pad" aria-labelledby="pushTitle">
            <h2 class="section-title" id="pushTitle">Notifikasi HP</h2>
            <p class="page-sub">Pengingat tetap masuk walau MeetAlert sedang ditutup.</p>

            <button type="button" class="btn btn-primary" id="pushButton" style="margin-top: 16px;"><x-icon name="device-mobile" /> <span>Aktifkan notifikasi HP</span></button>
            <p class="status-line" id="pushStatus" aria-live="polite"><x-icon name="warning-circle" :size="18" /><span>Memeriksa status notifikasi...</span></p>
            <p class="hint" style="margin-top: 12px; font-size: 13px; color: var(--ink-3);">Di iPhone, tambahkan MeetAlert ke Layar Utama dulu (Bagikan, lalu Tambah ke Layar Utama). Notifikasi hanya bisa aktif dari aplikasi yang terpasang.</p>
        </section>
    </div>

    <section class="sheet" aria-labelledby="historyTitle" style="margin-top: 16px;">
        <h2 class="section-title" id="historyTitle" style="padding: 18px 20px 12px;">Riwayat pengingat</h2>
        @if ($notifications->isEmpty())
            <div class="empty" style="border-top: 1px solid var(--rule);">
                <strong>Belum ada pengingat.</strong>
                <span>Pengingat muncul di sini saat waktu alarm sebuah meeting tiba.</span>
            </div>
        @else
            <ul class="history">
                @foreach ($notifications as $notification)
                    <li>
                        <span class="msg">{{ $notification->message }}</span>
                        <span class="meta num">
                            <span>Jadwal {{ $fmt($notification->scheduled_at) }}</span>
                            @if ($notification->snoozed_until)<span>Ditunda sampai {{ $fmt($notification->snoozed_until) }}</span>@endif
                            @if ($notification->sent_at)<span>Dikirim {{ $fmt($notification->sent_at) }}</span>@endif
                        </span>
                        @if ($notification->is_read)
                            <span class="tag tag-done"><x-icon name="bell-slash" :size="15" /> Dimatikan</span>
                        @else
                            <div class="acts">
                                <form action="{{ route('notifications.matikan', $notification->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm"><x-icon name="bell-slash" :size="18" /> Matikan</button>
                                </form>
                                <form action="{{ route('notifications.tunda', $notification->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-quiet btn-sm"><x-icon name="alarm" :size="18" /> Tunda 5 menit</button>
                                </form>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <template id="iconOn"><x-icon name="check-circle" :size="18" /></template>
    <template id="iconOff"><x-icon name="warning-circle" :size="18" /></template>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const Sound = window.MeetAlertSound;
    const names = @json($sounds);

    function setStatus(id, text, on) {
        const el = document.getElementById(id);
        el.classList.toggle('is-on', !!on);
        el.innerHTML = document.getElementById(on ? 'iconOn' : 'iconOff').innerHTML + '<span></span>';
        el.lastChild.textContent = text;
    }

    // ---------- Suara ----------
    const soundButton = document.getElementById('soundButton');
    const radios = document.querySelectorAll('input[name="sound"]');

    function syncSound() {
        radios.forEach((r) => { r.checked = r.value === Sound.choice(); });
        if (Sound.enabled()) {
            soundButton.className = 'btn btn-quiet';
            soundButton.lastElementChild.textContent = 'Uji suara alarm';
            setStatus('soundStatus', 'Aktif: ' + names[Sound.choice()] + '. Alarm berbunyi saat pengingat tiba.', true);
        } else {
            soundButton.className = 'btn btn-primary';
            soundButton.lastElementChild.textContent = 'Aktifkan suara di perangkat ini';
            setStatus('soundStatus', 'Suara alarm belum aktif.', false);
        }
    }

    async function preview(kind) {
        try {
            await Sound.preview(kind);
        } catch (error) {
            setStatus('soundStatus', 'Browser belum mengizinkan suara. Ketuk tombol aktifkan dulu.', false);
        }
    }

    radios.forEach((r) => r.addEventListener('change', function () {
        Sound.setChoice(r.value);
        syncSound();
        preview(r.value);
    }));
    // Tombol pratinjau: ketuk sekali putar, ketuk lagi berhenti; hanya satu suara berbunyi.
    const previewButtons = document.querySelectorAll('[data-preview]');
    previewButtons.forEach((b) => b.addEventListener('click', () => {
        if (Sound.playing() === b.dataset.preview) Sound.stopPreview();
        else preview(b.dataset.preview);
    }));
    document.addEventListener('meetalert:preview', (event) => {
        const kind = event.detail && event.detail.kind;
        previewButtons.forEach((b) => {
            const on = b.dataset.preview === kind;
            // Cincin progres mengikuti lama suara; animasi diulang dari nol tiap kali diputar.
            b.style.setProperty('--dur', (on ? event.detail.duration : 0) + 'ms');
            b.classList.remove('is-playing');
            if (on) { void b.offsetWidth; b.classList.add('is-playing'); }
            b.setAttribute('aria-pressed', String(on));
            b.setAttribute('aria-label', (on ? 'Hentikan ' : 'Dengarkan ') + b.dataset.label);
            b.querySelector('[data-icon-play]').hidden = on;
            b.querySelector('[data-icon-pause]').hidden = !on;
        });
    });
    window.addEventListener('pagehide', () => Sound.stopPreview());

    soundButton.addEventListener('click', async function () {
        if (Sound.enabled()) return preview(Sound.choice());
        soundButton.disabled = true;
        setStatus('soundStatus', 'Mengaktifkan suara...', false);
        try {
            await Sound.enable();
            syncSound();
        } catch (error) {
            setStatus('soundStatus', 'Gagal mengaktifkan suara. Coba ketuk lagi.', false);
        } finally {
            soundButton.disabled = false;
        }
    });

    syncSound();

    // ---------- Notifikasi HP (Web Push, logika bersama di meetalert.js) ----------
    const Push = window.MeetAlertPush;
    const pushButton = document.getElementById('pushButton');

    function pushOn() {
        pushButton.lastElementChild.textContent = 'Notifikasi HP aktif';
        setStatus('pushStatus', 'Notifikasi HP sudah aktif di perangkat ini.', true);
    }

    async function checkPush() {
        const permission = Push.permission();
        try {
            if (permission === 'unsupported') return setStatus('pushStatus', 'Browser ini belum mendukung notifikasi push.', false);
            if (permission === 'denied') return setStatus('pushStatus', 'Diblokir. Buka pengaturan situs di browser, lalu izinkan Notifikasi.', false);
            if (await Push.check()) return pushOn();
            setStatus('pushStatus', 'Belum aktif di perangkat ini.', false);
        } catch (error) {
            setStatus('pushStatus', 'Status belum bisa diperiksa. Ketuk aktifkan untuk mencoba lagi.', false);
        }
    }

    pushButton.addEventListener('click', async function () {
        pushButton.disabled = true;
        setStatus('pushStatus', 'Mengaktifkan notifikasi HP...', false);
        try {
            await Push.enable();
            pushOn();
        } catch (error) {
            console.error('Push notification error:', error);
            setStatus('pushStatus', error.message || 'Gagal mengaktifkan notifikasi HP.', false);
        } finally {
            pushButton.disabled = false;
        }
    });

    checkPush();
});
</script>
@endpush
