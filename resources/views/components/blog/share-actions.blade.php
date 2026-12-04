@props([
    'url' => '',
    'title' => '',
])

@php
    $encodedUrl = rawurlencode($url);
    $encodedTitle = rawurlencode($title);
@endphp

<section
    {{ $attributes->class(['flex flex-col gap-3 rounded-2xl border border-cream-300/60 bg-cream-50 p-5 dark:border-neutral-800 dark:bg-neutral-900']) }}
    data-share data-share-url="{{ $url }}" data-share-title="{{ $title }}"
    aria-label="{{ __('Share this article', 'sage') }}">
    <div class="flex flex-col gap-1">
        <h2 class="text-sm font-bold text-neutral-900 dark:text-neutral-100">{{ __('Share this post', 'sage') }}</h2>
        <p class="text-xs text-neutral-500 dark:text-neutral-400">{{ __('Send it to someone who would find it useful.', 'sage') }}</p>
    </div>

    <div class="flex flex-wrap gap-2">
        <button type="button" data-share-native hidden
            class="inline-flex min-h-10 items-center rounded-xl bg-neon-400 px-4 py-2 text-sm font-semibold text-neutral-900 transition hover:shadow-[0_0_20px_-5px_var(--color-neon-400)]">
            {{ __('Share', 'sage') }}
        </button>

        <a href="https://twitter.com/intent/tweet?url={{ $encodedUrl }}&text={{ $encodedTitle }}"
            target="_blank" rel="noopener noreferrer"
            class="inline-flex min-h-10 items-center rounded-xl border border-cream-300/60 bg-cream-50 px-4 py-2 text-sm font-semibold text-neutral-700 transition hover:border-neon-400 hover:text-neon-600 dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-300 dark:hover:text-neon-300">
            {{ __('Post on X', 'sage') }}
        </a>

        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $encodedUrl }}"
            target="_blank" rel="noopener noreferrer"
            class="inline-flex min-h-10 items-center rounded-xl border border-cream-300/60 bg-cream-50 px-4 py-2 text-sm font-semibold text-neutral-700 transition hover:border-neon-400 hover:text-neon-600 dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-300 dark:hover:text-neon-300">
            {{ __('Share on LinkedIn', 'sage') }}
        </a>

        <a href="mailto:?subject={{ $encodedTitle }}&body={{ $encodedUrl }}"
            class="inline-flex min-h-10 items-center rounded-xl border border-cream-300/60 bg-cream-50 px-4 py-2 text-sm font-semibold text-neutral-700 transition hover:border-neon-400 hover:text-neon-600 dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-300 dark:hover:text-neon-300">
            {{ __('Email', 'sage') }}
        </a>

        <button type="button" data-copy-link
            class="inline-flex min-h-10 items-center rounded-xl border border-cream-300/60 bg-cream-50 px-4 py-2 text-sm font-semibold text-neutral-700 transition hover:border-neon-400 hover:text-neon-600 dark:border-neutral-800 dark:bg-neutral-950 dark:text-neutral-300 dark:hover:text-neon-300">
            {{ __('Copy link', 'sage') }}
        </button>
    </div>

    <p class="min-h-5 text-xs text-neutral-500 dark:text-neutral-400" data-share-status role="status"
        aria-live="polite"></p>
</section>
