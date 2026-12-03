<div class="password">
    <input class="input" type="password" id="{{ $id }}" name="{{ $name }}" autocomplete="{{ $autocomplete }}" required
        @if (!empty($minlength)) minlength="{{ $minlength }}" @endif
        @if (!empty($placeholder)) placeholder="{{ $placeholder }}" @endif
        @if (!empty($describedby)) aria-describedby="{{ $describedby }}" @endif
        @error($name) aria-invalid="true" @enderror>
    <button type="button" class="btn btn-icon" data-toggle-password aria-controls="{{ $id }}" aria-pressed="false" aria-label="Tampilkan password">
        <span data-eye><x-icon name="eye" /></span>
        <span data-eye-off hidden><x-icon name="eye-slash" /></span>
    </button>
</div>
