@props([
    'showSearch' => true,
])

@php
    $categories = get_categories([
        'hide_empty' => true,
        'orderby' => 'count',
        'order' => 'DESC',
        'number' => 8,
    ]);
    $series = get_terms([
        'taxonomy' => 'series',
        'hide_empty' => true,
        'orderby' => 'count',
        'order' => 'DESC',
        'number' => 6,
    ]);
    $series = is_wp_error($series) ? [] : $series;
@endphp

<div {{ $attributes->class(['flex flex-col gap-4']) }}>
    @if ($showSearch)
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <x-search-form class="max-w-xl" />
            <x-blog.feed-link class="sm:ml-auto" />
        </div>
    @endif

    @if (!empty($categories) || !empty($series))
        <div class="flex flex-wrap items-center gap-2">
            <span class="mr-1 text-xs font-semibold uppercase tracking-wider text-neutral-500 dark:text-neutral-400">
                {{ __('Browse', 'sage') }}
            </span>

            @foreach ($categories as $category)
                <a href="{{ get_category_link($category) }}"
                    class="inline-flex min-h-9 items-center rounded-full border border-cream-300/60 bg-cream-50 px-3 py-1.5 text-xs font-semibold text-neutral-600 transition hover:border-neon-400 hover:text-neon-600 dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-400 dark:hover:text-neon-300">
                    {{ $category->name }}
                    <span class="ml-1.5 text-neutral-400">{{ number_format_i18n($category->count) }}</span>
                </a>
            @endforeach

            @foreach ($series as $term)
                <a href="{{ get_term_link($term) }}"
                    class="inline-flex min-h-9 items-center rounded-full border border-neon-400/50 bg-neon-400/10 px-3 py-1.5 text-xs font-semibold text-neutral-700 transition hover:bg-neon-400 hover:text-neutral-900 dark:border-neon-400/30 dark:text-neon-300 dark:hover:text-neutral-900">
                    {{ $term->name }}
                    <span class="ml-1.5 opacity-70">{{ number_format_i18n($term->count) }}</span>
                </a>
            @endforeach
        </div>
    @endif
</div>
