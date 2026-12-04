<x-bento.card :padded="false" class="w-full">
    <x-bento.embed-loader
        class="aspect-video w-full"
        src="https://www.youtube-nocookie.com/embed/MBRqu0YOH14"
        title="Optimistic Nihilism — Kurzgesagt"
        provider="YouTube"
        fallbackHref="https://www.youtube.com/watch?v=MBRqu0YOH14"
        fallbackLabel="{{ __('Open the video on YouTube', 'sage') }}"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
        :allow-fullscreen="true"
    />
</x-bento.card>
