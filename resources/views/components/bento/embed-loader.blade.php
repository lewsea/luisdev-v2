@props([
    'src',
    'title',
    'provider',
    'fallbackHref',
    'fallbackLabel' => __('Open content', 'sage'),
    'allow' => '',
    'allowFullscreen' => false,
])

<div
    {{ $attributes->class(['relative overflow-hidden bg-neutral-100 dark:bg-neutral-950']) }}
    data-embed
    data-embed-src="{{ $src }}"
    data-embed-title="{{ $title }}"
    data-embed-provider="{{ $provider }}"
    data-embed-allow="{{ $allow }}"
    data-embed-allowfullscreen="{{ $allowFullscreen ? 'true' : 'false' }}"
>
    <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 p-5 text-center">
        <span class="text-[11px] font-semibold uppercase tracking-wider text-neutral-500 dark:text-neutral-400">
            {{ $provider }}
        </span>
        <p class="text-sm text-neutral-600 dark:text-neutral-300">
            {{ sprintf(__('Loading %s...', 'sage'), $provider) }}
        </p>
        <a
            href="{{ $fallbackHref }}"
            target="_blank"
            rel="noopener noreferrer"
            data-analytics-event="Embed fallback opened"
            data-analytics-label="{{ $provider }}"
            class="inline-flex min-h-10 items-center text-xs font-medium text-neutral-600 underline decoration-neutral-400 underline-offset-4 hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-neutral-100"
        >
            {{ $fallbackLabel }}
        </a>
    </div>
</div>
