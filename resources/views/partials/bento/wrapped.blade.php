<x-bento.card :padded="false" class="flex w-full flex-col">
    <h2 class="mb-4 px-4 pt-4 text-xs font-semibold uppercase tracking-wider text-neutral-500 dark:text-neutral-400">
        {{ __('Goofy ahh songs', 'sage') }}
    </h2>
    <div class="px-4 pb-4">
        <img
            src="{{ asset('resources/images/spotify-wrapped-2026-720.webp') }}"
            srcset="{{ asset('resources/images/spotify-wrapped-2026-720.webp') }} 720w, {{ asset('resources/images/spotify-wrapped-2026.webp') }} 1080w"
            sizes="(min-width: 1024px) 32vw, (min-width: 640px) calc(50vw - 48px), calc(100vw - 66px)"
            alt="{{ __('My Spotify Wrapped 2026: top artists izna, TAEYEON, LE SSERAFIM, ILLIT and fromis_9; top song For My Dream; 47,030 minutes listened; top genre K-Pop', 'sage') }}"
            width="720"
            height="1280"
            loading="lazy"
            decoding="async"
            class="block h-auto w-full rounded-xl"
        />
    </div>
</x-bento.card>
