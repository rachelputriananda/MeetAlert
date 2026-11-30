<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengingat - MeetAlert</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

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

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: 600;
            color: #541b2b;
            font-size: 14px;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 13px;
            border: 1px solid #ead5dc;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            color: #604b53;
            background: #fffafb;
            transition: .2s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #c45d78;
            box-shadow: 0 0 0 3px rgba(196, 93, 120, .12);
            background: #ffffff;
        }

        textarea {
            resize: vertical;
            min-height: 105px;
        }

        .error {
            color: #dc3545;
            font-size: 12px;
            margin-top: 6px;
        }

        .button-group {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 15px;
            padding-top: 22px;
            border-top: 1px solid #f1e5e9;
        }

        button,
        .back-button {
            padding: 12px 22px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
            transition: .2s;
        }

        button {
            color: white;
            background: #873b50;
        }

        button:hover {
            background: #541b2b;
        }

        .back-button {
            color: #873b50;
            background: #fff0f3;
        }

        .back-button:hover {
            background: #f5dce3;
        }

        /* FLATPICKR */
        .flatpickr-calendar {
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(84, 27, 43, .15);
        }

        .flatpickr-day.selected,
        .flatpickr-day.startRange,
        .flatpickr-day.endRange {
            background: #873b50;
            border-color: #873b50;
        }

        .flatpickr-day.selected:hover {
            background: #541b2b;
            border-color: #541b2b;
        }

        .flatpickr-time input:hover,
        .flatpickr-time .flatpickr-am-pm:hover {
            background: #fff0f3;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
                align-items: flex-start;
            }

            .container {
                padding: 25px 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .full {
                grid-column: auto;
            }

            .button-group {
                flex-direction: column-reverse;
            }

            button,
            .back-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top-icon">✏️</div>

    <h1>Edit Pengingat</h1>

    <p class="subtitle">
        Perbarui informasi pengingat kegiatanmu.
    </p>

    <form method="POST" action="{{ route('meetings.update', $meeting->id) }}">
        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="form-group full">
                <label>Judul Pengingat</label>

                <input
                    type="text"
                    name="title"
                    value="{{ old('title', $meeting->title) }}"
                    placeholder="Contoh: Mengumpulkan tugas"
                    required
                >

                @error('title')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group full">
                <label>Catatan</label>

                <textarea
                    name="agenda"
                    placeholder="Tambahkan catatan jika diperlukan..."
                >{{ old('agenda', $meeting->agenda) }}</textarea>

                @error('agenda')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Tanggal</label>

                <input
                    type="date"
                    name="meeting_date"
                    value="{{ old('meeting_date', \Carbon\Carbon::parse($meeting->meeting_date)->format('Y-m-d')) }}"
                    required
                >

                @error('meeting_date')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Jam</label>

                <input
                    type="text"
                    name="start_time"
                    value="{{ old('start_time', \Carbon\Carbon::parse($meeting->start_time)->format('H:i')) }}"
                    placeholder="Pilih jam (24 jam)"
                    required
                >

                @error('start_time')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Pengulangan</label>

                <select name="repeat_type" required>
                    <option value="sekali" {{ old('repeat_type', $meeting->repeat_type) == 'sekali' ? 'selected' : '' }}>
                        Sekali
                    </option>

                    <option value="harian" {{ old('repeat_type', $meeting->repeat_type) == 'harian' ? 'selected' : '' }}>
                        Setiap Hari
                    </option>

                    <option value="mingguan" {{ old('repeat_type', $meeting->repeat_type) == 'mingguan' ? 'selected' : '' }}>
                        Setiap Minggu
                    </option>
                </select>

                @error('repeat_type')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Waktu Pengingat</label>

                <select name="reminder_before_minutes" required>
                    <option value="0" {{ old('reminder_before_minutes', $meeting->reminder_before_minutes) == 0 ? 'selected' : '' }}>
                        Tepat waktu
                    </option>

                    <option value="10" {{ old('reminder_before_minutes', $meeting->reminder_before_minutes) == 10 ? 'selected' : '' }}>
                        10 menit sebelum
                    </option>

                    <option value="60" {{ old('reminder_before_minutes', $meeting->reminder_before_minutes) == 60 ? 'selected' : '' }}>
                        1 jam sebelum
                    </option>

                    <option value="1440" {{ old('reminder_before_minutes', $meeting->reminder_before_minutes) == 1440 ? 'selected' : '' }}>
                        1 hari sebelum
                    </option>

                    <option value="2880" {{ old('reminder_before_minutes', $meeting->reminder_before_minutes) == 2880 ? 'selected' : '' }}>
                        2 hari sebelum
                    </option>
                </select>

                @error('reminder_before_minutes')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="button-group">

            <a href="{{ route('meetings.index') }}" class="back-button">
                Kembali
            </a>

            <button type="submit">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    flatpickr('input[name="start_time"]', {
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true,
        allowInput: true
    });
</script>

</body>
</html>
