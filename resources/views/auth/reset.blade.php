@extends('layouts.auth', ['variant' => 'register'])

@section('title', 'Password baru')
@section('kicker', 'Hampir selesai')
@section('headline', 'Buat password baru Anda.')

@section('content')
    <h1>Password baru</h1>

    @if ($errors->has('email'))
        <div class="flash flash-error" role="alert"><x-icon name="warning-circle" /> <span>{{ $errors->first('email') }}</span></div>
    @endif

    <form class="form auth-fields" method="POST" action="{{ route('password.update') }}" data-busy="Menyimpan...">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="ofield">
            <label for="email">Email</label>
            <x-icon name="envelope-simple" class="icon ofield-icon" />
            <input class="input" type="email" id="email" name="email" placeholder=" " value="{{ old('email', $email) }}" autocomplete="email" required>
        </div>

        <div class="ofield">
            <label for="password">Password baru (min. 8 karakter)</label>
            <x-icon name="lock-simple" class="icon ofield-icon" />
            @include('partials.password', ['id' => 'password', 'name' => 'password', 'autocomplete' => 'new-password', 'minlength' => 8, 'placeholder' => ' '])
            @error('password')<p class="error"><x-icon name="warning-circle" :size="16" />{{ $message }}</p>@enderror
        </div>

        <div class="ofield">
            <label for="password_confirmation">Ulangi password baru</label>
            <x-icon name="lock-simple" class="icon ofield-icon" />
            @include('partials.password', ['id' => 'password_confirmation', 'name' => 'password_confirmation', 'autocomplete' => 'new-password', 'placeholder' => ' '])
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg">Simpan password</button>
    </form>

    <p class="auth-alt"><a href="{{ route('login') }}">Kembali masuk</a></p>
@endsection
