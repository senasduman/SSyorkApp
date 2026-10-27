@props(['user'])

@if(Auth::check() && Auth::id() !== $user->id)
    @if(Auth::user()->isFollowing($user))
        <form action="{{ route('users.unfollow', $user) }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-line">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="m17 11 5 5m0-5-5 5"/></svg>
                Takipten çık
            </button>
        </form>
    @else
        <form action="{{ route('users.follow', $user) }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="btn-ink">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg>
                Takip et
            </button>
        </form>
    @endif
@endif
