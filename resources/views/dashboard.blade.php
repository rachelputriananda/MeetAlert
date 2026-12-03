@extends('layouts.app')

@section('title', 'Hari ini')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title" id="pageTitle">Hari ini</h1>
            <p class="page-sub num" id="pageDate"></p>
        </div>
    </div>

    <nav class="weektabs" id="weekTabs" aria-label="Pilih hari dalam minggu ini"></nav>
    <div class="sheet spread">
        <div class="spread-main">
            <section aria-labelledby="nextHeading">
                <h2 class="sr-only" id="nextHeading">Meeting berikutnya</h2>
                <div id="nextSlot"></div>
            </section>

            <section class="daypage" aria-labelledby="dayTitle">
                <div class="daypage-head">
                    <h2 class="daypage-title" id="dayTitle"></h2>
                    <span class="daypage-count" id="dayCount"></span>
                </div>
                <div id="dayBody" aria-live="polite"></div>
            </section>
        </div>

        <aside class="spread-side">
            <div class="month-toggle">
                <button type="button" class="btn btn-quiet" id="monthToggle" aria-expanded="false" aria-controls="monthSheet">
                    <x-icon name="calendar-blank" /> Lihat kalender bulan
                </button>
            </div>
            <section id="monthSheet" aria-labelledby="monthTitle" hidden>
                <div class="month-head">
                    <h2 class="month-title" id="monthTitle"></h2>
                    <div class="month-nav">
                        <button type="button" class="btn btn-icon" id="prevMonth" aria-label="Bulan sebelumnya"><x-icon name="caret-left" /></button>
                        <button type="button" class="btn btn-icon" id="nextMonth" aria-label="Bulan berikutnya"><x-icon name="caret-right" /></button>
                    </div>
                </div>
                <div class="month-grid" id="monthGrid"></div>
            </section>
        </aside>
    </div>

    <template id="iconRepeat"><x-icon name="repeat" :size="15" /></template>
    <template id="iconBell"><x-icon name="bell" :size="15" /></template>
    <template id="iconCheck"><x-icon name="check" :size="15" /></template>
@endsection

@push('scripts')
<script>
(function () {
    const meetings = @json($meetings);
    const createUrl = @json(route('meetings.create'));
    const showUrl = @json(url('meetings')) + '/';

    const MONTHS = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const DAYS = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const REPEAT = { sekali: 'Sekali', harian: 'Setiap hari', mingguan: 'Setiap minggu' };
    const REMIND = { 0: 'Tepat waktu', 10: '10 menit sebelum', 60: '1 jam sebelum', 1440: '1 hari sebelum', 2880: '2 hari sebelum' };

    const today = new Date(); today.setHours(0, 0, 0, 0);
    let selected = new Date(today);
    let month = new Date(today.getFullYear(), today.getMonth(), 1);

    const $ = (id) => document.getElementById(id);
    const icon = (id) => $(id).innerHTML;
    const pad = (n) => String(n).padStart(2, '0');
    const iso = (d) => d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
    const same = (a, b) => iso(a) === iso(b);
    const hhmm = (t) => (t || '').substring(0, 5).replace(':', '.');
    const longDate = (d) => DAYS[d.getDay()] + ', ' + d.getDate() + ' ' + MONTHS[d.getMonth()] + ' ' + d.getFullYear();
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    // Agenda pada satu tanggal, mengikuti aturan pengulangan (sama seperti versi sebelumnya).
    function on(date) {
        const day = iso(date);
        return meetings.filter(function (m) {
            const start = m.meeting_date;
            if (!start || day < start) return false;
            const repeat = m.repeat_type || 'sekali';
            if (repeat === 'harian') return true;
            if (repeat === 'mingguan') {
                const diff = Math.round((new Date(day + 'T00:00:00') - new Date(start + 'T00:00:00')) / 86400000);
                return diff % 7 === 0;
            }
            return day === start;
        }).sort((a, b) => (a.start_time || '').localeCompare(b.start_time || ''));
    }

    // Meeting berikutnya yang belum lewat, dicari sampai 60 hari ke depan.
    function nextMeeting() {
        const now = new Date();
        for (let i = 0; i < 60; i++) {
            const d = new Date(today); d.setDate(d.getDate() + i);
            for (const m of on(d)) {
                if (m.status === 'completed' || !m.start_time) continue;
                const [h, min] = m.start_time.split(':').map(Number);
                const at = new Date(d); at.setHours(h, min, 0, 0);
                if (at > now) return { m, at, d };
            }
        }
        return null;
    }

    function until(at) {
        const mins = Math.round((at - new Date()) / 60000);
        if (mins < 1) return 'sebentar lagi';
        if (mins < 60) return 'dalam ' + mins + ' menit';
        const h = Math.floor(mins / 60), r = mins % 60;
        if (h < 24) return 'dalam ' + h + ' jam' + (r ? ' ' + r + ' menit' : '');
        const days = Math.round(h / 24);
        return 'dalam ' + days + ' hari';
    }

    function renderNext() {
        const n = nextMeeting();
        const slot = $('nextSlot');
        if (!n) {
            slot.innerHTML = '<div class="next"><span class="next-title">Belum ada meeting yang akan datang.</span>' +
                '<span class="next-meta"><a href="' + createUrl + '" style="text-decoration:underline">Tulis agenda baru</a></span></div>';
            return;
        }
        const day = same(n.d, today) ? 'Hari ini' : DAYS[n.d.getDay()] + ', ' + n.d.getDate() + ' ' + MONTHS[n.d.getMonth()];
        slot.innerHTML = '<div class="next">' +
            '<span class="next-line"><span class="next-time num">' + hhmm(n.m.start_time) + '</span>' +
            '<span class="next-until">' + until(n.at) + '</span></span>' +
            '<a class="next-title" href="' + showUrl + n.m.id + '">' + esc(n.m.title) + '</a>' +
            '<span class="next-meta">' + day + ' · alarm ' + (REMIND[n.m.reminder_before_minutes] || '').toLowerCase() + '</span>' +
            '</div>';
    }

    function renderWeek() {
        const nav = $('weekTabs');
        const start = new Date(selected); start.setDate(start.getDate() - ((start.getDay() + 6) % 7));
        nav.innerHTML = '';
        for (let i = 0; i < 7; i++) {
            const d = new Date(start); d.setDate(start.getDate() + i);
            const count = on(d).length;
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'weektab' + (same(d, today) ? ' is-today' : '');
            b.setAttribute('aria-pressed', String(same(d, selected)));
            b.setAttribute('aria-label', longDate(d) + ', ' + (count ? count + ' agenda' : 'tidak ada agenda'));
            b.innerHTML = '<span class="weektab-day">' + DAYS[d.getDay()].slice(0, 3) + '</span>' +
                '<span class="weektab-date num">' + d.getDate() + '</span>' +
                '<span class="weektab-count num">' + (count || '') + '</span>';
            b.addEventListener('click', () => select(d));
            nav.appendChild(b);
        }
    }

    function entry(m) {
        const done = m.status === 'completed';
        return '<a class="entry' + (done ? ' is-done' : '') + '" href="' + showUrl + m.id + '">' +
            '<span class="entry-time num">' + hhmm(m.start_time) + '</span>' +
            '<span class="entry-title">' + esc(m.title) + '</span>' +
            (done ? '<span class="tag tag-done">' + icon('iconCheck') + 'Selesai</span>' : '<span></span>') +
            '<span class="entry-meta"><span>' + icon('iconRepeat') + (REPEAT[m.repeat_type] || 'Sekali') + '</span>' +
            '<span>' + icon('iconBell') + (REMIND[m.reminder_before_minutes] || '-') + '</span></span>' +
            '</a>';
    }

    function renderDay() {
        const list = on(selected);
        const isToday = same(selected, today);
        $('pageTitle').textContent = isToday ? 'Hari ini' : DAYS[selected.getDay()];
        $('pageDate').textContent = longDate(selected);
        $('dayTitle').textContent = isToday ? 'Agenda hari ini' : 'Agenda ' + selected.getDate() + ' ' + MONTHS[selected.getMonth()];
        $('dayCount').textContent = list.length ? list.length + ' agenda' : '';

        const body = $('dayBody');
        if (!list.length) {
            body.innerHTML = '<div class="empty" style="border-top:1px solid var(--rule)"><strong>Halaman ini masih kosong.</strong>' +
                '<span>Tidak ada meeting pada ' + longDate(selected) + '.</span>' +
                '<a class="btn btn-quiet" href="' + createUrl + '?tanggal=' + iso(selected) + '">Tulis agenda di tanggal ini</a></div>';
            return;
        }

        // Rentang jam mengikuti agenda hari itu (dan jam sekarang bila hari ini), supaya baris kosong tidak memenuhi layar.
        const hours = list.map((m) => Number((m.start_time || '0').split(':')[0]));
        if (isToday) hours.push(new Date().getHours());
        const from = Math.max(0, Math.min(...hours) - 1), to = Math.min(23, Math.max(...hours) + 1);
        let html = '<div class="hours">';
        for (let h = from; h <= to; h++) {
            const items = list.filter((m) => Number((m.start_time || '0').split(':')[0]) === h);
            html += '<div class="hour" data-hour="' + h + '"><span class="hour-label num">' + pad(h) + '.00</span>' +
                '<div class="hour-slot">' + items.map(entry).join('') + '</div></div>';
        }
        body.innerHTML = html + '</div>';

        if (isToday) placeNowLine(from, to);
    }

    function placeNowLine(from, to) {
        const now = new Date();
        const h = now.getHours();
        if (h < from || h > to) return;
        const row = document.querySelector('.hour[data-hour="' + h + '"]');
        const wrap = row.parentElement;
        const line = document.createElement('div');
        line.className = 'nowline';
        line.style.top = (row.offsetTop + row.offsetHeight * (now.getMinutes() / 60)) + 'px';
        line.innerHTML = '<span class="num">' + pad(h) + '.' + pad(now.getMinutes()) + '</span>';
        line.setAttribute('aria-hidden', 'true');
        wrap.appendChild(line);
    }

    function renderMonth() {
        $('monthTitle').textContent = MONTHS[month.getMonth()] + ' ' + month.getFullYear();
        const grid = $('monthGrid');
        grid.innerHTML = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'].map((d) => '<span class="month-dow">' + d + '</span>').join('');
        const lead = (new Date(month.getFullYear(), month.getMonth(), 1).getDay() + 6) % 7;
        const total = new Date(month.getFullYear(), month.getMonth() + 1, 0).getDate();
        for (let i = 0; i < lead; i++) grid.insertAdjacentHTML('beforeend', '<span class="month-cell is-out" aria-hidden="true"></span>');
        for (let day = 1; day <= total; day++) {
            const d = new Date(month.getFullYear(), month.getMonth(), day);
            const count = on(d).length;
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'month-cell' + (same(d, today) ? ' is-today' : '');
            b.setAttribute('aria-pressed', String(same(d, selected)));
            b.setAttribute('aria-label', longDate(d) + ', ' + (count ? count + ' agenda' : 'tidak ada agenda'));
            b.innerHTML = '<span class="d num">' + day + '</span><span class="c num">' + (count || '') + '</span>';
            b.addEventListener('click', () => select(d));
            grid.appendChild(b);
        }
        const tail = (7 - ((lead + total) % 7)) % 7;
        for (let i = 0; i < tail; i++) grid.insertAdjacentHTML('beforeend', '<span class="month-cell is-out" aria-hidden="true"></span>');
    }

    function select(d) {
        selected = new Date(d);
        if (selected.getMonth() !== month.getMonth() || selected.getFullYear() !== month.getFullYear()) {
            month = new Date(selected.getFullYear(), selected.getMonth(), 1);
        }
        renderWeek(); renderDay(); renderMonth();
    }

    function shiftMonth(step) {
        month = new Date(month.getFullYear(), month.getMonth() + step, 1);
        renderMonth();
    }

    $('prevMonth').addEventListener('click', () => shiftMonth(-1));
    $('nextMonth').addEventListener('click', () => shiftMonth(1));

    // Geser kalender bulan ke kiri/kanan dengan jari atau mouse (tombol panah tetap tersedia).
    let startX = null, startY = 0;
    $('monthGrid').addEventListener('pointerdown', (e) => { startX = e.clientX; startY = e.clientY; });
    $('monthGrid').addEventListener('pointerup', (e) => {
        if (startX === null) return;
        const dx = e.clientX - startX, dy = e.clientY - startY;
        startX = null;
        if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) shiftMonth(dx < 0 ? 1 : -1);
    });

    const toggle = $('monthToggle');
    toggle.addEventListener('click', () => {
        const open = $('monthSheet').hidden;
        $('monthSheet').hidden = !open;
        toggle.setAttribute('aria-expanded', String(open));
    });

    renderNext(); renderWeek(); renderDay(); renderMonth();

    // Perbarui hitung mundur dan garis "sekarang" tiap menit.
    setInterval(() => { renderNext(); if (same(selected, today)) renderDay(); }, 60000);
})();
</script>
@endpush
