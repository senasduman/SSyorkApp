<x-app-layout>
    @include('profile._show', [
        'user' => $user,
        'playlists' => $playlists,
        'albums' => $albums,
        'isOwnProfile' => $isOwnProfile ?? (auth()->id() === $user->id),
    ])
</x-app-layout>
