@if ($user->isAdmin())<span class="tag tag-admin"><x-icon name="shield-check" :size="14" /> Admin</span>@endif
@if ($user->disabled_at)<span class="tag tag-off"><x-icon name="prohibit" :size="14" /> Nonaktif</span>@endif
@if ($user->google_token)<span class="tag tag-ok"><x-icon name="google-logo" :size="14" /> Google</span>@endif
