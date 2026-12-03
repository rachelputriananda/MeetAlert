<nav class="filters admin-tabs" aria-label="Menu admin">
    <a class="chip" href="{{ route('admin.index') }}" aria-pressed="{{ request()->routeIs('admin.index') ? 'true' : 'false' }}"><x-icon name="chart-bar" :size="18" /> Ringkasan</a>
    <a class="chip" href="{{ route('admin.users') }}" aria-pressed="{{ request()->routeIs('admin.users*') ? 'true' : 'false' }}"><x-icon name="users-three" :size="18" /> Pengguna</a>
</nav>
