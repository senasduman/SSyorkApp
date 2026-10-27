<x-app-layout>
    @include('profile._show', [
        'user' => $user,
        'playlists' => $playlists,
        'albums' => $albums,
        'isOwnProfile' => true,
    ])
</x-app-layout>
