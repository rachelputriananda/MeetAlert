@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <h1>Masuk</h1>
    <p class="lead">Buka agenda meeting Anda.</p>

    @if (session('success'))
        <div class="flash" role="status"><x-icon name="check-circle" /> <span>{{ session('success') }}</span></div>
    @endif

    @if ($errors->any())
        <div class="flash flash-error" role="alert" id="loginError"><x-icon name="warning-circle" /> <span>{{ $errors->first() }}</span></div>
    @endif

    <div class="sheet auth-sheet">
        <form class="form" method="POST" action="{{ route('login.process') }}" data-busy="Memeriksa akun...">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input class="input" type="email" id="email" name="email" value="{{ old('email') }}"
                    autocomplete="email" inputmode="email" required autofocus
                    @if ($errors->any()) aria-invalid="true" aria-describedby="loginError" @endif>
            </div>

            <div class="field">
                <label for="password">Password</label>
                @include('partials.password', ['id' => 'password', 'name' => 'password', 'autocomplete' => 'current-password'])
            </div>

            <button type="submit" class="btn btn-primary btn-block"><x-icon name="sign-in" /> Masuk</button>
        </form>
    </div>

    <p class="auth-alt">Belum punya akun? <a href="{{ route('register') }}">Daftar akun baru</a></p>
@endsection
