@if ($users->isEmpty())
    <div class="empty"><strong>Tidak ada pengguna yang cocok.</strong></div>
@else
    <ul class="user-list">
        @foreach ($users as $user)
            <li>
                <a class="user-row" href="{{ route('admin.users.show', $user) }}">
                    @include('partials.avatar', ['size' => 40, 'avatarUser' => $user])
                    <span class="user-main">
                        <span class="user-name">{{ $user->name }}</span>
                        <span class="user-mail">{{ $user->email }}</span>
                        <span class="user-tags">@include('admin._badges')</span>
                    </span>
                    <span class="user-meta">
                        @isset($user->meetings_count)<span class="num">{{ $user->meetings_count }} agenda</span>@endisset
                        <span>{{ $user->created_at?->translatedFormat('d M Y') }}</span>
                    </span>
                    <x-icon name="caret-right" :size="18" class="icon user-go" />
                </a>
            </li>
        @endforeach
    </ul>
@endif
