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
            min-height: 100vh;
            background: linear-gradient(135deg, #541b2b, #873b50, #c45d78);
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 100%;
            max-width: 760px;
            background: #ffffff;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(45, 10, 23, .2);
        }

        .top-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff0f3;
            color: #873b50;
            font-size: 26px;
            border-radius: 12px;
            margin-bottom: 18px;
        }

        h1 {
            color: #541b2b;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #927b83;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .detail {
            background: #fff5f6;
            border: 1px solid #f1dfe5;
            padding: 18px;
            border-radius: 10px;
            min-width: 0;
        }

        .detail.full {
            grid-column: 1 / -1;
        }

        .detail label {
            display: block;
            color: #927b83;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .detail p {
            color: #541b2b;
            font-size: 15px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .button-group {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 25px;
            padding-top: 22px;
            border-top: 1px solid #f1e5e9;
        }

        .back-button,
        .edit-button {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
        }

        .back-button {
            background: #fff0f3;
            color: #873b50;
        }

        .back-button:hover {
            background: #f5dce3;
        }

        .edit-button {
            background: #873b50;
            color: white;
        }

        .edit-button:hover {
            background: #541b2b;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
                align-items: flex-start;
            }

            .container {
                padding: 25px 20px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .detail.full {
                grid-column: auto;
            }

            .button-group {
                flex-direction: column-reverse;
            }

            .back-button,
            .edit-button {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top-icon">📋</div>

    <h1>Detail Pengingat</h1>

    <p class="subtitle">
        Informasi lengkap mengenai pengingat kegiatanmu.
    </p>

    <div class="detail-grid">

        <div class="detail full">
            <label>Judul Pengingat</label>
            <p>{{ $meeting->title }}</p>
        </div>

        <div class="detail full">
            <label>Catatan</label>
            <p>{{ $meeting->agenda ?: '-' }}</p>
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

    </div>

    <div class="button-group">

        <a href="{{ route('meetings.index') }}" class="back-button">
            Kembali
        </a>

        <a href="{{ route('meetings.edit', $meeting->id) }}" class="edit-button">
            Edit Pengingat
        </a>

    </div>

</div>

</body>
</html>
