@extends('layouts.app')

@section('title', 'Tulis agenda')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Tulis agenda</h1>
            <p class="page-sub">MeetAlert membunyikan alarm sesuai waktu yang Anda pilih.</p>
        </div>
    </div>

    <form class="sheet sheet-pad form entry-sheet" method="POST" action="{{ route('meetings.store') }}" data-busy="Menyimpan...">
        @csrf
        @include('meetings._form')

        <div class="form-actions">
            <a class="btn btn-quiet" href="{{ url()->previous() === url()->current() ? route('meetings.index') : url()->previous() }}">Batal</a>
            <button type="submit" class="btn btn-primary"><x-icon name="check" /> Simpan agenda</button>
        </div>
    </form>
@endsection
