@extends('layouts.auth')

@section('title', 'Kebijakan Privasi')

@section('content')
    <article class="legal">
        <h1>Kebijakan Privasi</h1>
        <p class="lead">Berlaku sejak 3 Desember 2026.</p>

        <h2>Data yang kami simpan</h2>
        <ul>
            <li>Nama, email, dan password (disimpan dalam bentuk hash) untuk akun Anda.</li>
            <li>Agenda yang Anda tulis: nama, catatan, tanggal, jam, pengulangan, dan waktu alarm.</li>
            <li>Foto profil, bila Anda memasangnya.</li>
            <li>Alamat langganan notifikasi browser, supaya pengingat bisa dikirim ke perangkat Anda.</li>
            <li>Token Google Calendar, bila Anda menyambungkannya.</li>
        </ul>

        <h2>Data dari Google</h2>
        <p>Saat Anda masuk dengan Google, MeetAlert hanya membaca nama dan alamat email akun Google Anda untuk membuat atau membuka akun.</p>
        <p>Saat Anda menyambungkan Google Calendar, MeetAlert memakai izin <code>calendar.events</code> hanya untuk membuat, mengubah, dan menghapus acara yang berasal dari agenda MeetAlert Anda sendiri. MeetAlert tidak membaca acara lain di kalender Anda.</p>
        <p>Penggunaan dan pengiriman informasi yang diterima dari Google API oleh MeetAlert mengikuti <a href="https://developers.google.com/terms/api-services-user-data-policy" rel="noopener">Google API Services User Data Policy</a>, termasuk ketentuan Limited Use.</p>

        <h2>Penggunaan data</h2>
        <p>Data dipakai hanya untuk menjalankan MeetAlert: menyimpan agenda, membunyikan pengingat, dan menyinkronkan kalender. Data tidak dijual, tidak dipakai untuk iklan, dan tidak dibagikan ke pihak lain di luar layanan yang dibutuhkan (layanan notifikasi browser dan Google).</p>

        <h2>Menghapus data</h2>
        <p>Anda bisa menghapus agenda dan foto profil kapan saja dari aplikasi. Untuk memutus Google Calendar, cabut akses MeetAlert di <a href="https://myaccount.google.com/permissions" rel="noopener">pengaturan akun Google</a>. Untuk menghapus akun beserta seluruh datanya, hubungi pengelola MeetAlert lewat email dukungan yang tercantum di layar persetujuan Google.</p>

        <p class="auth-alt"><a href="{{ route('login') }}">Kembali ke halaman masuk</a> · <a href="{{ route('legal.terms') }}">Ketentuan Layanan</a></p>
    </article>
@endsection
