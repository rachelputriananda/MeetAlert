@extends('layouts.app')

@section('title', 'Ubah agenda')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Ubah agenda</h1>
            <p class="page-sub">Alarm dijadwalkan ulang setelah perubahan disimpan.</p>
        </div>
    </div>

    <form class="sheet sheet-pad form entry-sheet" method="POST" action="{{ route('meetings.update', $meeting) }}" data-busy="Menyimpan...">
        @csrf
        @method('PUT')
        @include('meetings._form', ['meeting' => $meeting])

        <div class="form-actions">
            <a class="btn btn-quiet" href="{{ route('meetings.show', $meeting) }}">Batal</a>
            <button type="submit" class="btn btn-primary"><x-icon name="check" /> Simpan perubahan</button>
        </div>
    </form>
@endsection
