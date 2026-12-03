@extends('layouts.auth', ['variant' => 'register'])

@section('title', 'Daftar')
@section('kicker', 'Akun baru')
@section('headline', 'Jangan ada agenda yang terlewat.')

@section('content')
    <h1>Daftar akun</h1>

    <form class="form auth-fields" action="{{ route('register.process') }}" method="POST" data-busy="Membuat akun...">
        @csrf
        <div class="ofield">
            <label for="name">Nama lengkap</label>
            <x-icon name="user" class="icon ofield-icon" />
            <input class="input" type="text" id="name" name="name" placeholder=" " value="{{ old('name') }}" autocomplete="name" required autofocus
                @error('name') aria-invalid="true" aria-describedby="nameError" @enderror>
            @error('name')<p class="error" id="nameError"><x-icon name="warning-circle" :size="16" />{{ $message }}</p>@enderror
        </div>

        <div class="ofield">
            <label for="email">Email</label>
            <x-icon name="envelope-simple" class="icon ofield-icon" />
            <input class="input" type="email" id="email" name="email" placeholder=" " value="{{ old('email') }}" autocomplete="email" inputmode="email" required
                @error('email') aria-invalid="true" aria-describedby="emailError" @enderror>
            @error('email')<p class="error" id="emailError"><x-icon name="warning-circle" :size="16" />{{ $message }}</p>@enderror
        </div>

        <div class="ofield">
            <label for="password">Password (minimal 8 karakter)</label>
            <x-icon name="lock-simple" class="icon ofield-icon" />
            @include('partials.password', ['id' => 'password', 'name' => 'password', 'autocomplete' => 'new-password', 'minlength' => 8, 'placeholder' => ' '])
            @error('password')<p class="error"><x-icon name="warning-circle" :size="16" />{{ $message }}</p>@enderror
        </div>

        <div class="ofield">
            <label for="password_confirmation">Ulangi password</label>
            <x-icon name="lock-simple" class="icon ofield-icon" />
            @include('partials.password', ['id' => 'password_confirmation', 'name' => 'password_confirmation', 'autocomplete' => 'new-password', 'placeholder' => ' '])
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg">Buat akun</button>
    </form>

    @if (config('services.google.client_id'))
        <div class="or-line"><span>atau</span></div>
        <a class="btn btn-google btn-block btn-lg" href="{{ route('google.login') }}">
            <svg class="icon" width="20" height="20" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9 3.5l6.7-6.7C35.6 2.4 30.2 0 24 0 14.6 0 6.6 5.4 2.6 13.3l7.8 6C12.3 13.6 17.7 9.5 24 9.5z"/><path fill="#4285F4" d="M46.1 24.5c0-1.6-.1-3.1-.4-4.5H24v9h12.4c-.5 2.9-2.2 5.3-4.6 6.9l7.4 5.7c4.3-4 6.9-9.9 6.9-17.1z"/><path fill="#FBBC05" d="M10.4 28.7c-.5-1.4-.8-3-.8-4.7s.3-3.3.8-4.7l-7.8-6C1 16.5 0 20.1 0 24s1 7.5 2.6 10.7l7.8-6z"/><path fill="#34A853" d="M24 48c6.5 0 11.9-2.1 15.8-5.8l-7.4-5.7c-2.1 1.4-4.8 2.3-8.4 2.3-6.3 0-11.7-4.1-13.6-9.8l-7.8 6C6.6 42.6 14.6 48 24 48z"/></svg>
            Daftar dengan Google
        </a>
    @endif

    <p class="auth-alt">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    <p class="auth-alt auth-legal"><a href="{{ route('legal.privacy') }}">Kebijakan Privasi</a> · <a href="{{ route('legal.terms') }}">Ketentuan Layanan</a></p>
@endsection
