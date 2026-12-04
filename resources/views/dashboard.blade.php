@extends('layouts.app')

@section('title', 'Hari ini')

@section('content')
    <div class="cal-layout">
        <section class="cal-card sheet" aria-labelledby="calTitle">
            <div class="cal-head">
                <div>
                    <h1 class="cal-title" id="calTitle"></h1>
                    <p class="cal-sub num" id="calSub"></p>
                </div>
                <div class="cal-nav">
                    <button type="button" class="btn btn-quiet btn-sm" id="calToday" hidden>Hari ini</button>
                    <button type="button" class="btn btn-icon" id="calPrev"><x-icon name="caret-left" /></button>
                    <button type="button" class="btn btn-icon" id="calNext"><x-icon name="caret-right" /></button>
                </div>
            </div>

            <div class="cal-dow" aria-hidden="true">
                <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
            </div>
            <div class="cal-grid" id="calGrid"></div>

            <button type="button" class="cal-expand" id="calExpand" aria-expanded="false" aria-controls="calGrid" aria-label="Tampilkan kalender sebulan">
                <x-icon name="caret-down" :size="22" />
            </button>
        </section>

        <section class="agenda" aria-labelledby="agendaTitle">
            <h2 class="agenda-title" id="agendaTitle"></h2>
            <div id="agendaList" aria-live="polite"></div>
        </section>
    </div>

    <dialog class="confirm meet-modal" id="meetModal" aria-labelledby="mmTitle">
        <div class="mm-top">
            <span class="mm-when num" id="mmWhen"></span>
            <form method="dialog"><button class="btn btn-icon" aria-label="Tutup"><x-icon name="x" /></button></form>
        </div>
        <h2 class="welcome-title" id="mmTitle"></h2>
        <p class="mm-time num" id="mmTime"></p>
        <dl class="mm-facts" id="mmFacts"></dl>
        <div class="mm-acts">
            <a class="btn btn-primary" id="mmEdit" href="#"><x-icon name="pencil-simple" :size="18" /> Ubah</a>
            <form method="POST" id="mmDone" action="#">
                @csrf
                <button type="submit" class="btn btn-quiet"><x-icon name="check" :size="18" /> Tandai selesai</button>
            </form>
        </div>
    </dialog>

    <template id="iRepeat"><x-icon name="repeat" :size="18" /></template>
    <template id="iBell"><x-icon name="bell" :size="18" /></template>
    <template id="iPin"><x-icon name="map-pin" :size="18" /></template>
    <template id="iNote"><x-icon name="note" :size="18" /></template>
@endsection

@push('scripts')
<script>
(function () {
    const meetings = @json($meetings);
    const baseUrl = @json(url('meetings')) + '/';
    const createUrl = @json(route('meetings.create'));

    const MONTHS = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const DAYS = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const REPEAT = { sekali: 'Sekali', harian: 'Setiap hari', mingguan: 'Setiap minggu' };
    const REMIND = { 0: 'Tepat waktu', 10: '10 menit sebelum', 60: '1 jam sebelum', 1440: '1 hari sebelum', 2880: '2 hari sebelum' };

    const $ = (id) => document.getElementById(id);
    const icon = (id) => $(id).innerHTML;
    const pad = (n) => String(n).padStart(2, '0');
    const iso = (d) => d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
    const same = (a, b) => iso(a) === iso(b);
    const hhmm = (t) => (t || '').substring(0, 5).replace(':', '.');
    const addDays = (d, n) => new Date(d.getFullYear(), d.getMonth(), d.getDate() + n);
    const monday = (d) => addDays(d, -((d.getDay() + 6) % 7));
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    let today = new Date(); today.setHours(0, 0, 0, 0);
    let selected = new Date(today);
    let view = new Date(today.getFullYear(), today.getMonth(), 1); // bulan yang tampil saat kalender dibuka penuh
    let expanded = false;

    // Agenda pada satu tanggal, mengikuti aturan pengulangan.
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

    function minutes(t) { const [h, m] = (t || '0:0').split(':'); return (+h) * 60 + (+m); }

    // Sedang berlangsung: hari ini, antara jam mulai dan selesai (tanpa jam selesai dianggap 1 jam).
    function running(m, date) {
        if (m.status === 'completed' || !same(date, today)) return false;
        const now = new Date(), cur = now.getHours() * 60 + now.getMinutes();
        const start = minutes(m.start_time);
        const end = m.end_time ? minutes(m.end_time) : start + 60;
        return cur >= start && cur < end;
    }

    function timeRange(m) {
        return hhmm(m.start_time) + (m.end_time ? ' – ' + hhmm(m.end_time) : '');
    }

    function longDate(d) { return DAYS[d.getDay()] + ', ' + d.getDate() + ' ' + MONTHS[d.getMonth()] + ' ' + d.getFullYear(); }

    function relLabel(d) {
        const diff = Math.round((d - today) / 86400000);
        if (diff === 0) return 'Hari ini';
        if (diff === 1) return 'Besok';
        if (diff === -1) return 'Kemarin';
        return DAYS[d.getDay()];
    }

    function renderHead() {
        const m = expanded ? view : selected;
        $('calTitle').textContent = MONTHS[m.getMonth()] + ' ' + m.getFullYear();
        $('calSub').textContent = longDate(selected);
        const showsToday = expanded
            ? view.getMonth() === today.getMonth() && view.getFullYear() === today.getFullYear() && same(selected, today)
            : same(selected, today);
        $('calToday').hidden = showsToday;
        $('calPrev').setAttribute('aria-label', expanded ? 'Bulan sebelumnya' : 'Minggu sebelumnya');
        $('calNext').setAttribute('aria-label', expanded ? 'Bulan berikutnya' : 'Minggu berikutnya');
    }

    function renderGrid() {
        let start, count;
        if (expanded) {
            start = monday(view);
            const last = new Date(view.getFullYear(), view.getMonth() + 1, 0);
            count = Math.round((addDays(monday(last), 7) - start) / 86400000);
        } else {
            start = monday(selected);
            count = 7;
        }
        const grid = $('calGrid');
        grid.innerHTML = '';
        for (let i = 0; i < count; i++) {
            const d = addDays(start, i);
            const n = on(d).length;
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'cal-day' + (same(d, today) ? ' is-today' : '')
                + (expanded && d.getMonth() !== view.getMonth() ? ' is-out' : '');
            b.setAttribute('aria-pressed', String(same(d, selected)));
            b.setAttribute('aria-label', longDate(d) + (n ? ', ' + n + ' agenda' : ''));
            b.innerHTML = '<span class="n">' + d.getDate() + '</span><span class="dot"' + (n ? '' : ' hidden') + '></span>';
            b.addEventListener('click', () => select(d));
            grid.appendChild(b);
        }
        $('calExpand').setAttribute('aria-expanded', String(expanded));
        $('calExpand').setAttribute('aria-label', expanded ? 'Tampilkan minggu ini saja' : 'Tampilkan kalender sebulan');
    }

    function renderAgenda() {
        const list = on(selected);
        $('agendaTitle').textContent = relLabel(selected) + ' · ' + selected.getDate() + ' ' + MONTHS[selected.getMonth()];
        const box = $('agendaList');
        if (!list.length) {
            box.innerHTML = '<div class="agenda-empty"><p>' + (same(selected, today) ? 'Tidak ada agenda hari ini.' : 'Tidak ada agenda di tanggal ini.')
                + '</p><a class="btn btn-quiet btn-sm" href="' + createUrl + '">Buat agenda</a></div>';
            return;
        }
        box.innerHTML = '<ul class="agenda-list">' + list.map(function (m) {
            const done = m.status === 'completed';
            const live = running(m, selected);
            const badge = done ? '<span class="tag tag-done">Selesai</span>' : (live ? '<span class="tag tag-live">Sedang berlangsung</span>' : '');
            return '<li><button type="button" class="agenda-card' + (done ? ' is-done' : '') + (live ? ' is-live' : '') + '" data-id="' + m.id + '">'
                + '<span class="agenda-card-title">' + esc(m.title) + '</span>'
                + (badge ? '<span class="agenda-card-badge">' + badge + '</span>' : '')
                + '<span class="agenda-card-time num">' + timeRange(m) + (m.location ? ' · ' + esc(m.location) : '') + '</span>'
                + '</button></li>';
        }).join('') + '</ul>';
    }

    function render() { renderHead(); renderGrid(); renderAgenda(); }

    function select(d) {
        selected = new Date(d);
        view = new Date(selected.getFullYear(), selected.getMonth(), 1);
        render();
    }

    function shift(step) {
        if (expanded) {
            view = new Date(view.getFullYear(), view.getMonth() + step, 1);
            renderHead(); renderGrid();
        } else {
            select(addDays(selected, step * 7));
        }
    }

    $('calPrev').addEventListener('click', () => shift(-1));
    $('calNext').addEventListener('click', () => shift(1));
    $('calToday').addEventListener('click', () => select(today));
    $('calExpand').addEventListener('click', () => {
        expanded = !expanded;
        view = new Date(selected.getFullYear(), selected.getMonth(), 1);
        renderHead(); renderGrid();
    });

    // Geser kalender ke kiri/kanan dengan jari.
    let sx = null, sy = 0;
    $('calGrid').addEventListener('pointerdown', (e) => { sx = e.clientX; sy = e.clientY; });
    $('calGrid').addEventListener('pointerup', (e) => {
        if (sx === null) return;
        const dx = e.clientX - sx, dy = e.clientY - sy;
        sx = null;
        if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) shift(dx < 0 ? 1 : -1);
    });

    // Modal detail agenda.
    const modal = $('meetModal');
    function fact(iconId, label, value, pre) {
        return '<div><dt>' + icon(iconId) + '<span class="sr-only">' + label + '</span></dt><dd' + (pre ? ' class="pre"' : '') + '>' + esc(value) + '</dd></div>';
    }
    $('agendaList').addEventListener('click', (e) => {
        const card = e.target.closest('.agenda-card');
        if (!card) return;
        const m = meetings.find((x) => String(x.id) === card.dataset.id);
        if (!m) return;
        const done = m.status === 'completed';
        const live = running(m, selected);
        $('mmWhen').innerHTML = esc(longDate(selected))
            + (done ? ' <span class="tag tag-done">Selesai</span>' : (live ? ' <span class="tag tag-live">Sedang berlangsung</span>' : ''));
        $('mmTitle').textContent = m.title;
        $('mmTime').textContent = timeRange(m);
        let facts = fact('iRepeat', 'Ulangi', REPEAT[m.repeat_type] || 'Sekali')
            + fact('iBell', 'Alarm', REMIND[+m.reminder_before_minutes] || '-');
        if (m.location) facts += fact('iPin', 'Lokasi', m.location);
        if (m.agenda) facts += fact('iNote', 'Catatan', m.agenda, true);
        if (m.notes) facts += fact('iNote', 'Catatan tambahan', m.notes, true);
        $('mmFacts').innerHTML = facts;
        $('mmEdit').href = baseUrl + m.id + '/edit';
        $('mmDone').action = baseUrl + m.id + '/complete';
        $('mmDone').hidden = done;
        modal.showModal();
    });
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.close(); });

    render();

    // Perbarui label "Sedang berlangsung" tiap menit; ganti hari saat lewat tengah malam.
    setInterval(() => {
        const now = new Date(); now.setHours(0, 0, 0, 0);
        if (!same(now, today)) { const wasToday = same(selected, today); today = now; if (wasToday) select(today); else render(); }
        else renderAgenda();
    }, 60000);
})();
</script>
@endpush
