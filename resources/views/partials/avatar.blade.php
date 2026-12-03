@php($u = $avatarUser ?? auth()->user())
@if ($u->avatarUrl())
    <img class="avatar avatar-img {{ $class ?? '' }}" src="{{ $u->avatarUrl() }}" alt="" width="{{ $size }}" height="{{ $size }}" style="width: {{ $size }}px; height: {{ $size }}px;">
@else
    <span class="avatar {{ $class ?? '' }}" aria-hidden="true" style="width: {{ $size }}px; height: {{ $size }}px; font-size: {{ round($size * 0.42) }}px;">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span>
@endif
