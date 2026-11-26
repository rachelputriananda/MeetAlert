<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengingat - MeetAlert</title>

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
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #334155;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dbe2ea;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            background: white;
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button, .back-button {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        button {
            background: #102b50;
            color: white;
        }

        .back-button {
            background: #e2e8f0;
            color: #334155;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Pengingat</h1>
    <p class="subtitle">Perbarui informasi pengingat kegiatanmu.</p>

    <form method="POST" action="{{ route('meetings.update', $meeting->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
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

        <div class="form-group">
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
                type="time"
                name="start_time"
                value="{{ old('start_time', \Carbon\Carbon::parse($meeting->start_time)->format('H:i')) }}"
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

        <div class="button-group">
            <button type="submit">Simpan Perubahan</button>
            <a href="{{ route('meetings.index') }}" class="back-button">Kembali</a>
        </div>

    </form>

</div>

</body>
</html>
