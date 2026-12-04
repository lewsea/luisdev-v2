<x-bento.card class="flex w-full flex-1 flex-col">
    <x-bento.embed-loader
        class="h-[410px] w-full rounded-xl"
        src="https://open.spotify.com/embed/playlist/0MT0S0HbyaUVciCuuCBEvZ?utm_source=generator&theme=0&si=d0a9d300fa8a4a97"
        title="{{ __('On Repeat Spotify playlist', 'sage') }}"
        provider="Spotify"
        fallbackHref="https://open.spotify.com/playlist/0MT0S0HbyaUVciCuuCBEvZ"
        fallbackLabel="{{ __('Open the playlist on Spotify', 'sage') }}"
        allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
        :allow-fullscreen="true"
    />
</x-bento.card>
