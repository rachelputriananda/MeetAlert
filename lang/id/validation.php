<?php

// Pesan validasi bahasa Indonesia untuk aturan yang dipakai MeetAlert.
return [
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'email' => ':Attribute harus berupa alamat email yang benar.',
    'unique' => ':Attribute sudah terdaftar. Masuk dengan akun itu atau pakai :attribute lain.',
    'confirmed' => 'Ulangi password belum sama dengan password.',
    'date' => ':Attribute harus berupa tanggal yang benar.',
    'integer' => ':Attribute harus berupa angka.',
    'in' => 'Pilihan :attribute tidak tersedia.',
    'min' => [
        'string' => ':Attribute minimal :min karakter.',
    ],
    'max' => [
        'string' => ':Attribute maksimal :max karakter.',
    ],

    'attributes' => [
        'name' => 'nama lengkap',
        'email' => 'email',
        'password' => 'password',
        'title' => 'judul meeting',
        'agenda' => 'catatan',
        'meeting_date' => 'tanggal',
        'start_time' => 'jam mulai',
        'repeat_type' => 'ulangi',
        'reminder_before_minutes' => 'waktu alarm',
    ],
];
