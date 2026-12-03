@extends('layouts.app')

@section('title', $meeting->title)

@php
    $date = \Carbon\Carbon::parse($meeting->meeting_date);
    $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $repeat = ['sekali' => 'Sekali', 'harian' => 'Setiap hari', 'mingguan' => 'Setiap minggu'];
    $remind = [0 => 'Tepat waktu', 10 => '10 menit sebelum', 60 => '1 jam sebelum', 1440 => '1 hari sebelum', 2880 => '2 hari sebelum'];
    $done = $meeting->status === 'completed';
@endphp

@section('content')
    <p style="margin-bottom: 14px;">
        <a href="{{ route('meetings.index') }}" class="btn btn-quiet btn-sm"><x-icon name="arrow-left" :size="18" /> Daftar kegiatan</a>
    </p>

    <article class="sheet sheet-pad entry-sheet">
        <div class="entry-when">
            <span class="t num">{{ \Carbon\Carbon::parse($meeting->start_time)->format('H.i') }}</span>
            <span class="d">{{ $days[$date->dayOfWeek] }}, {{ $date->day }} {{ $months[$date->month - 1] }} {{ $date->year }}</span>
            @if ($done)
                <span class="tag tag-done"><x-icon name="check" :size="15" /> Selesai</span>
            @endif
        </div>

        <h1 class="entry-heading">{{ $meeting->title }}</h1>
        @if ($meeting->agenda)
            <p class="entry-note">{{ $meeting->agenda }}</p>
        @else
            <p class="entry-note" style="color: var(--ink-3);">Tidak ada catatan.</p>
        @endif

        <dl class="facts">
            <div><dt>Ulangi</dt><dd><x-icon name="repeat" :size="18" /> {{ $repeat[$meeting->repeat_type] ?? '-' }}</dd></div>
            <div><dt>Alarm</dt><dd><x-icon name="bell" :size="18" /> {{ $remind[(int) $meeting->reminder_before_minutes] ?? '-' }}</dd></div>
        </dl>

        <div class="entry-actions">
            <a class="btn btn-primary" href="{{ route('meetings.edit', $meeting) }}"><x-icon name="pencil-simple" :size="18" /> Ubah</a>
            @unless ($done)
                <form action="{{ route('meetings.complete', $meeting) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-quiet"><x-icon name="check" :size="18" /> Tandai selesai</button>
                </form>
            @endunless
            <a class="btn btn-quiet" href="{{ route('meetings.calendar', $meeting) }}"><x-icon name="download-simple" :size="18" /> Simpan ke kalender HP</a>

            <form class="push" action="{{ route('meetings.destroy', $meeting) }}" method="POST"
                  data-confirm="Hapus “{{ $meeting->title }}”?" data-confirm-text="Agenda dan pengingatnya terhapus permanen dan tidak bisa dikembalikan." data-confirm-ok="Hapus">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger"><x-icon name="trash" :size="18" /> Hapus</button>
            </form>
        </div>
    </article>
@endsection
