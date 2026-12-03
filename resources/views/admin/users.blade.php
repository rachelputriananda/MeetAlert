@extends('layouts.app')

@section('title', 'Pengguna')

@php
    $filters = ['' => 'Semua', 'admin' => 'Admin', 'google' => 'Google tersambung', 'nonaktif' => 'Nonaktif'];
@endphp

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Pengguna</h1>
            <p class="page-sub">{{ $users->total() }} akun</p>
        </div>
    </div>

    @include('admin._tabs')

    <form class="admin-search" method="GET" action="{{ route('admin.users') }}" role="search">
        <label class="sr-only" for="q">Cari nama atau email</label>
        <span class="admin-search-field">
            <x-icon name="magnifying-glass" :size="18" />
            <input class="input" type="search" id="q" name="q" value="{{ $q }}" placeholder="Cari nama atau email" autocomplete="off">
        </span>
        @if ($filter)<input type="hidden" name="filter" value="{{ $filter }}">@endif
        <button type="submit" class="btn btn-primary">Cari</button>
    </form>

    <nav class="filters" aria-label="Saring pengguna">
        @foreach ($filters as $value => $label)
            <a class="chip" href="{{ route('admin.users', array_filter(['q' => $q, 'filter' => $value])) }}" aria-pressed="{{ (string) $filter === (string) $value ? 'true' : 'false' }}">{{ $label }}</a>
        @endforeach
    </nav>

    <section class="sheet">
        @include('admin._list', ['users' => $users])
    </section>

    @if ($users->hasPages())
        <nav class="pager" aria-label="Halaman">
            @if ($users->onFirstPage())
                <span class="btn btn-quiet btn-sm" aria-disabled="true"><x-icon name="caret-left" :size="16" /> Sebelumnya</span>
            @else
                <a class="btn btn-quiet btn-sm" href="{{ $users->previousPageUrl() }}"><x-icon name="caret-left" :size="16" /> Sebelumnya</a>
            @endif
            <span class="num">{{ $users->currentPage() }} / {{ $users->lastPage() }}</span>
            @if ($users->hasMorePages())
                <a class="btn btn-quiet btn-sm" href="{{ $users->nextPageUrl() }}">Berikutnya <x-icon name="caret-right" :size="16" /></a>
            @else
                <span class="btn btn-quiet btn-sm" aria-disabled="true">Berikutnya <x-icon name="caret-right" :size="16" /></span>
            @endif
        </nav>
    @endif
@endsection
