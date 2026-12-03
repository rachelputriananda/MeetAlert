@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
    <h1>Daftar akun</h1>
    <p class="lead">Satu akun untuk mencatat dan diingatkan jadwal meeting Anda.</p>

    <div class="sheet auth-sheet">
        <form class="form" action="{{ route('register.process') }}" method="POST" data-busy="Membuat akun...">
            @csrf
            <div class="field">
                <label for="name">Nama lengkap</label>
                <input class="input" type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus
                    @error('name') aria-invalid="true" aria-describedby="nameError" @enderror>
                @error('name')<p class="error" id="nameError"><x-icon name="warning-circle" :size="16" />{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input class="input" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" inputmode="email" required
                    @error('email') aria-invalid="true" aria-describedby="emailError" @enderror>
                @error('email')<p class="error" id="emailError"><x-icon name="warning-circle" :size="16" />{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                @include('partials.password', ['id' => 'password', 'name' => 'password', 'autocomplete' => 'new-password', 'minlength' => 8, 'describedby' => 'passwordHint'])
                <p class="hint" id="passwordHint">Minimal 8 karakter.</p>
                @error('password')<p class="error"><x-icon name="warning-circle" :size="16" />{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Ulangi password</label>
                @include('partials.password', ['id' => 'password_confirmation', 'name' => 'password_confirmation', 'autocomplete' => 'new-password'])
            </div>

            <button type="submit" class="btn btn-primary btn-block"><x-icon name="user-plus" /> Buat akun</button>
        </form>
    </div>

    <p class="auth-alt">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
