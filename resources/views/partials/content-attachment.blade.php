@php
    $parentPost = wp_get_post_parent_id(get_the_ID());
    $mimeType = get_post_mime_type(get_the_ID());
    $caption = get_the_excerpt() ?: wp_get_attachment_caption(get_the_ID());
@endphp

<article @php(post_class('mx-auto w-full max-w-4xl'))>
    <header class="mb-8 flex flex-col gap-4">
        <x-blog.breadcrumbs />

        <div class="flex flex-wrap items-center gap-3">
            <x-bento.eyebrow class="text-neon-600 dark:text-neon-300">
                {{ __('Attachment', 'sage') }}
            </x-bento.eyebrow>

            @if ($parentPost)
                <a href="{{ get_permalink($parentPost) }}"
                    class="text-sm font-medium text-neutral-500 underline decoration-neutral-300 underline-offset-4 transition hover:text-neon-600 dark:text-neutral-400 dark:decoration-neutral-700 dark:hover:text-neon-300">
                    &larr; {{ __('Back to article', 'sage') }}
                </a>
            @endif
        </div>

        <h1 class="text-3xl font-bold leading-tight tracking-tight text-neutral-900 sm:text-4xl dark:text-neutral-100">
            {{ get_the_title() }}
        </h1>
    </header>

    <figure class="overflow-hidden rounded-2xl border border-cream-300/60 bg-cream-50 dark:border-neutral-800 dark:bg-neutral-900">
        @if (str_starts_with($mimeType, 'image/'))
            {!! wp_get_attachment_image(get_the_ID(), 'full', false, [
                'class' => 'h-auto w-full',
                'loading' => 'eager',
                'decoding' => 'async',
            ]) !!}
        @elseif (str_starts_with($mimeType, 'video/'))
            {!! wp_video_shortcode(['src' => wp_get_attachment_url(get_the_ID())]) !!}
        @elseif (str_starts_with($mimeType, 'audio/'))
            <div class="p-6">
                {!! wp_audio_shortcode(['src' => wp_get_attachment_url(get_the_ID())]) !!}
            </div>
        @else
            <div class="flex flex-col items-center gap-4 p-10 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-neutral-400" fill="none"
                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5A3.375 3.375 0 0 0 10.125 2.25H7.5A2.25 2.25 0 0 0 5.25 4.5v15A2.25 2.25 0 0 0 7.5 21.75h9.75a2.25 2.25 0 0 0 2.25-2.25v-2.25" />
                </svg>

                <a href="{{ wp_get_attachment_url(get_the_ID()) }}"
                    class="inline-flex min-h-11 items-center rounded-xl bg-neon-400 px-5 py-2.5 text-sm font-semibold text-neutral-900 transition hover:shadow-[0_0_24px_-5px_var(--color-neon-400)]">
                    {{ __('Download attachment', 'sage') }}
                </a>
            </div>
        @endif

        @if ($caption)
            <figcaption
                class="border-t border-cream-300/60 px-5 py-3 text-sm text-neutral-600 dark:border-neutral-800 dark:text-neutral-400">
                {{ $caption }}
            </figcaption>
        @endif
    </figure>
</article>
