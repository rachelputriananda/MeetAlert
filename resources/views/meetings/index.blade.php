@extends('layouts.app')

@section('title', 'Daftar kegiatan')

@php
    $repeat = ['sekali' => 'Sekali', 'harian' => 'Setiap hari', 'mingguan' => 'Setiap minggu'];
    $remind = [0 => 'Tepat waktu', 10 => '10 menit sebelum', 60 => '1 jam sebelum', 1440 => '1 hari sebelum', 2880 => '2 hari sebelum'];
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
@endphp

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Daftar kegiatan</h1>
            <p class="page-sub" id="listCount" aria-live="polite">{{ $meetings->count() }} kegiatan</p>
        </div>
    </div>

    @if ($meetings->isEmpty())
        <div class="sheet empty">
            <strong>Belum ada kegiatan.</strong>
            <span>Tulis meeting pertama Anda, lalu MeetAlert akan membunyikan alarm sebelum dimulai.</span>
            <a class="btn btn-primary" href="{{ route('meetings.create') }}"><x-icon name="plus" /> Tulis agenda</a>
        </div>
    @else
        <div class="filters" role="group" aria-label="Saring kegiatan">
            <button type="button" class="chip" data-filter="all" aria-pressed="true">Semua</button>
            <button type="button" class="chip" data-filter="today" aria-pressed="false">Hari ini</button>
            <button type="button" class="chip" data-filter="7days" aria-pressed="false">7 hari ke depan</button>
            <button type="button" class="chip" data-filter="done" aria-pressed="false">Selesai</button>
        </div>

        <div class="sheet">
            <ol class="ledger" id="ledger">
                @foreach ($meetings as $meeting)
                    @php
                        $date = \Carbon\Carbon::parse($meeting->meeting_date);
                        $status = $meeting->display_status;
                    @endphp
                    <li class="ledger-row {{ $status === 'completed' ? 'is-done' : '' }}" data-date="{{ $date->format('Y-m-d') }}" data-status="{{ $status }}">
                        <div class="ledger-date num" aria-hidden="true">
                            <span class="dd">{{ $date->format('d') }}</span>
                            <span class="mm">{{ $months[$date->month - 1] }}</span>
                            <span class="yy">{{ $date->format('Y') }}</span>
                        </div>
                        <div class="ledger-body">
                            <div class="ledger-top">
                                <span class="ledger-time num">{{ \Carbon\Carbon::parse($meeting->start_time)->format('H.i') }}</span>
                                <a class="ledger-title" href="{{ route('meetings.show', $meeting) }}">
                                    <span class="sr-only">{{ $date->day }} {{ $months[$date->month - 1] }} {{ $date->year }}, </span>{{ $meeting->title }}
                                </a>
                                @if ($status === 'completed')
                                    <span class="tag tag-done"><x-icon name="check" :size="15" /> Selesai</span>
                                @elseif ($status === 'overdue')
                                    <span class="tag tag-overdue"><x-icon name="warning-circle" :size="15" /> Terlewat</span>
                                @elseif ($status === 'today')
                                    <span class="tag tag-today"><x-icon name="clock" :size="15" /> Hari ini</span>
                                @else
                                    <span class="tag"><x-icon name="calendar-check" :size="15" /> Terjadwal</span>
                                @endif
                            </div>
                            <div class="ledger-meta">
                                <span><x-icon name="repeat" :size="16" /> {{ $repeat[$meeting->repeat_type] ?? '-' }}</span>
                                <span><x-icon name="bell" :size="16" /> {{ $remind[(int) $meeting->reminder_before_minutes] ?? '-' }}</span>
                            </div>
                            @if ($meeting->agenda)
                                <p class="ledger-note">{{ \Illuminate\Support\Str::limit($meeting->agenda, 160) }}</p>
                            @endif
                            <div class="ledger-actions">
                                <a class="btn btn-quiet btn-sm btn-icon-sm" href="{{ route('meetings.edit', $meeting) }}" aria-label="Ubah {{ $meeting->title }}"><x-icon name="pencil-simple" :size="18" /> <span class="label">Ubah</span></a>
                                @if ($status !== 'completed')
                                    <form action="{{ route('meetings.complete', $meeting) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-quiet btn-sm"><x-icon name="check" :size="18" /> Tandai selesai</button>
                                    </form>
                                @endif
                                <form class="push" action="{{ route('meetings.destroy', $meeting) }}" method="POST"
                                      data-confirm="Hapus “{{ $meeting->title }}”?" data-confirm-text="Agenda dan pengingatnya terhapus permanen dan tidak bisa dikembalikan." data-confirm-ok="Hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" aria-label="Hapus {{ $meeting->title }}"><x-icon name="trash" :size="18" /> <span class="label">Hapus</span></button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ol>
            <div class="empty" id="filterEmpty" hidden>
                <strong>Tidak ada kegiatan di saringan ini.</strong>
                <span>Pilih saringan lain atau tulis agenda baru.</span>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
(function () {
    const chips = document.querySelectorAll('[data-filter]');
    const rows = document.querySelectorAll('#ledger .ledger-row');
    if (!chips.length) return;

    function apply(filter) {
        const now = new Date();
        const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        let shown = 0;
        rows.forEach(function (row) {
            const [y, m, d] = row.dataset.date.split('-').map(Number);
            const diff = Math.round((new Date(y, m - 1, d) - today) / 86400000);
            const done = row.dataset.status === 'completed';
            const show = filter === 'all' ||
                (filter === 'done' && done) ||
                (filter === 'today' && !done && row.dataset.status === 'today') ||
                (filter === '7days' && !done && diff >= 0 && diff < 7);
            row.hidden = !show;
            if (show) shown++;
        });
        document.getElementById('listCount').textContent = shown + ' kegiatan';
        document.getElementById('filterEmpty').hidden = shown !== 0;
    }

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            chips.forEach((c) => c.setAttribute('aria-pressed', String(c === chip)));
            apply(chip.dataset.filter);
        });
    });
})();
</script>
@endpush
