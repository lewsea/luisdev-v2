@props([
    'posts' => [],
])

@if (!empty($posts))
    <section {{ $attributes->class(['mt-14 border-t border-cream-300/60 pt-10 dark:border-neutral-800']) }}
        aria-labelledby="related-posts-title">
        <div class="mb-6 flex flex-col gap-2">
            <x-bento.eyebrow class="text-neon-600 dark:text-neon-300">
                {{ __('Keep reading', 'sage') }}
            </x-bento.eyebrow>
            <h2 id="related-posts-title"
                class="text-2xl font-bold tracking-tight text-neutral-900 dark:text-neutral-100">
                {{ __('Related posts', 'sage') }}
            </h2>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $relatedPost)
                @php(setup_postdata($GLOBALS['post'] = $relatedPost))
                <x-post-card :featured="false" />
            @endforeach
            @php(wp_reset_postdata())
        </div>
    </section>
@endif
