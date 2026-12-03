@extends('layouts.auth')

@section('title', 'Ketentuan Layanan')

@section('content')
    <article class="legal">
        <h1>Ketentuan Layanan</h1>
        <p class="lead">Berlaku sejak 3 Desember 2026.</p>

        <h2>Layanan</h2>
        <p>MeetAlert membantu Anda mencatat agenda dan mengirim pengingat lewat notifikasi browser, suara alarm di dalam aplikasi, dan (bila disambungkan) Google Calendar.</p>

        <h2>Tanggung jawab pengguna</h2>
        <ul>
            <li>Jaga kerahasiaan akun dan password Anda.</li>
            <li>Isi agenda adalah tanggung jawab Anda. Jangan menyimpan data yang melanggar hukum.</li>
        </ul>

        <h2>Keterbatasan</h2>
        <p>Pengingat bergantung pada koneksi internet, izin notifikasi, dan pengaturan perangkat Anda. Saat perangkat terkunci, browser hanya mengizinkan notifikasi sistem, bukan musik alarm. MeetAlert tidak menjamin setiap pengingat pasti sampai, jadi untuk acara penting gunakan juga pengingat lain.</p>

        <h2>Perubahan</h2>
        <p>Ketentuan ini dapat diperbarui. Versi terbaru selalu tersedia di halaman ini.</p>

        <p class="auth-alt"><a href="{{ route('login') }}">Kembali ke halaman masuk</a> · <a href="{{ route('legal.privacy') }}">Kebijakan Privasi</a></p>
    </article>
@endsection
