@php
    $m = $meeting ?? null;
    $val = fn ($key, $default = null) => old($key, $m?->{$key} ?? $default);
    $date = old('meeting_date', $m ? \Carbon\Carbon::parse($m->meeting_date)->format('Y-m-d') : request('tanggal'));
    $time = old('start_time', $m ? \Carbon\Carbon::parse($m->start_time)->format('H:i') : null);
    $repeat = ['sekali' => 'Sekali', 'harian' => 'Setiap hari', 'mingguan' => 'Setiap minggu'];
    $remind = [0 => 'Tepat waktu', 10 => '10 menit sebelum', 60 => '1 jam sebelum', 1440 => '1 hari sebelum', 2880 => '2 hari sebelum'];
@endphp

@if ($errors->any())
    <div class="flash flash-error" role="alert" tabindex="-1" id="formErrors">
        <x-icon name="warning-circle" />
        <span>Periksa lagi isian yang ditandai: {{ $errors->count() }} isian belum benar.</span>
    </div>
@endif

<div class="field">
    <label for="title">Judul meeting</label>
    <input class="input" type="text" id="title" name="title" value="{{ $val('title') }}" maxlength="255" required
        @unless ($m) autofocus @endunless
        @error('title') aria-invalid="true" aria-describedby="titleError" @enderror>
    @error('title')<p class="error" id="titleError"><x-icon name="warning-circle" :size="16" />{{ $message }}</p>@enderror
</div>

<div class="form-row two">
    <div class="field">
        <label for="meeting_date">Tanggal</label>
        <input class="input num" type="date" id="meeting_date" name="meeting_date" value="{{ $date }}" required
            @error('meeting_date') aria-invalid="true" aria-describedby="dateError" @enderror>
        @error('meeting_date')<p class="error" id="dateError"><x-icon name="warning-circle" :size="16" />{{ $message }}</p>@enderror
    </div>
    <div class="field">
        <label for="start_time">Jam mulai</label>
        <input class="input num" type="time" id="start_time" name="start_time" value="{{ $time }}" step="60" required
            @error('start_time') aria-invalid="true" aria-describedby="timeError" @enderror>
        @error('start_time')<p class="error" id="timeError"><x-icon name="warning-circle" :size="16" />{{ $message }}</p>@enderror
    </div>
</div>

<fieldset class="field">
    <legend>Ulangi</legend>
    <div class="segments">
        @foreach ($repeat as $value => $label)
            <label class="segment">
                <input type="radio" name="repeat_type" value="{{ $value }}" @checked($val('repeat_type', 'sekali') === $value) required>
                <span>{{ $label }}</span>
            </label>
        @endforeach
    </div>
    @error('repeat_type')<p class="error"><x-icon name="warning-circle" :size="16" />{{ $message }}</p>@enderror
</fieldset>

<fieldset class="field">
    <legend>Bunyikan alarm</legend>
    <div class="segments">
        @foreach ($remind as $value => $label)
            <label class="segment">
                <input type="radio" name="reminder_before_minutes" value="{{ $value }}" @checked((int) $val('reminder_before_minutes', 0) === $value) required>
                <span>{{ $label }}</span>
            </label>
        @endforeach
    </div>
    @error('reminder_before_minutes')<p class="error"><x-icon name="warning-circle" :size="16" />{{ $message }}</p>@enderror
</fieldset>

<div class="field">
    <label for="agenda">Catatan <span style="font-weight: 500; color: var(--ink-3);">(opsional)</span></label>
    <textarea class="input" id="agenda" name="agenda" aria-describedby="agendaHint" @error('agenda') aria-invalid="true" @enderror>{{ $val('agenda') }}</textarea>
    <p class="hint" id="agendaHint">Misalnya bahan yang perlu dibawa atau poin yang mau dibahas.</p>
    @error('agenda')<p class="error"><x-icon name="warning-circle" :size="16" />{{ $message }}</p>@enderror
</div>

@push('scripts')
<script>
    document.getElementById('formErrors')?.focus();
    document.querySelectorAll('form[data-busy]').forEach(function (form) {
        form.addEventListener('submit', function () {
            const button = form.querySelector('[type="submit"]');
            if (form.checkValidity() && button) { button.disabled = true; button.lastChild.textContent = ' ' + form.dataset.busy; }
        });
    });
</script>
@endpush
