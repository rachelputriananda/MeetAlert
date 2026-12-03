@extends('layouts.auth', ['variant' => 'register'])

@section('title', 'Lupa sandi')
@section('kicker', 'Lupa sandi')
@section('headline', 'Kami bantu buatkan password baru.')

@section('content')
    <h1>Lupa sandi</h1>

    @if (session('success'))
        <div class="flash" role="status"><x-icon name="check-circle" /> <span>{{ session('success') }}</span></div>
    @else
        <p class="auth-sub">
            @if ($mailReady)
                Masukkan email akun Anda. Kami kirim tautan untuk membuat password baru.
            @else
                Masukkan email akun Anda. Admin MeetAlert akan membuatkan password baru.
            @endif
        </p>
    @endif

    <form class="form auth-fields" method="POST" action="{{ route('password.email') }}" data-busy="Mengirim...">
        @csrf
        <div class="ofield">
            <label for="email">Email</label>
            <x-icon name="envelope-simple" class="icon ofield-icon" />
            <input class="input" type="email" id="email" name="email" placeholder=" " value="{{ old('email') }}" autocomplete="email" inputmode="email" required autofocus
                @error('email') aria-invalid="true" aria-describedby="emailError" @enderror>
            @error('email')<p class="error" id="emailError"><x-icon name="warning-circle" :size="16" />{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="btn btn-primary btn-block btn-lg">{{ $mailReady ? 'Kirim tautan' : 'Kirim ke admin' }}</button>
    </form>

    <p class="auth-alt">Ingat password? <a href="{{ route('login') }}">Kembali masuk</a></p>
@endsection
