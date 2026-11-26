<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengingat - MeetAlert</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f1f5f9;
            padding: 35px;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        h1 {
            color: #102b50;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 30px;
        }

        .detail {
            margin-bottom: 22px;
        }

        .detail label {
            display: block;
            color: #64748b;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .detail p {
            color: #334155;
            font-size: 16px;
            font-weight: 600;
        }

        .back-button {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background: #102b50;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Detail Pengingat</h1>
    <p class="subtitle">Informasi lengkap mengenai pengingat kegiatanmu.</p>

    <div class="detail">
        <label>Judul Pengingat</label>
        <p>{{ $meeting->title }}</p>
    </div>

    <div class="detail">
        <label>Catatan</label>
        <p>{{ $meeting->agenda ?? '-' }}</p>
    </div>

    <div class="detail">
        <label>Tanggal</label>
        <p>{{ \Carbon\Carbon::parse($meeting->meeting_date)->format('d-m-Y') }}</p>
    </div>

    <div class="detail">
        <label>Jam</label>
        <p>{{ \Carbon\Carbon::parse($meeting->start_time)->format('H:i') }}</p>
    </div>

    <div class="detail">
        <label>Pengulangan</label>
        <p>{{ ucfirst($meeting->repeat_type) }}</p>
    </div>

    <div class="detail">
        <label>Waktu Pengingat</label>
        <p>
            @switch($meeting->reminder_before_minutes)
                @case(0)
                    Tepat waktu
                    @break
                @case(10)
                    10 menit sebelum
                    @break
                @case(60)
                    1 jam sebelum
                    @break
                @case(1440)
                    1 hari sebelum
                    @break
                @case(2880)
                    2 hari sebelum
                    @break
                @default
                    -
            @endswitch
        </p>
    </div>

    <a href="{{ route('meetings.index') }}" class="back-button">
        Kembali
    </a>

</div>

</body>
</html>
