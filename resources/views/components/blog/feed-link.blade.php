<a href="{{ get_feed_link() }}" {{ $attributes->class([
    'inline-flex min-h-10 items-center gap-2 rounded-xl border border-cream-300/60 bg-cream-50 px-3 py-2 text-sm font-semibold text-neutral-700 transition hover:border-neon-400 hover:text-neon-600 dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-300 dark:hover:text-neon-300',
]) }} aria-label="{{ __('Subscribe to the RSS feed', 'sage') }}">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
        stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M12.75 19.5a7.5 7.5 0 0 0-8.25-8.25M12.75 12a7.5 7.5 0 0 0-8.25-8.25M12.75 4.5a7.5 7.5 0 0 0-8.25-8.25M6 19.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z" />
    </svg>
    {{ __('RSS', 'sage') }}
</a>
