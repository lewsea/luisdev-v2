@props([
    'series' => [],
    'navigation' => [],
])

@if (!empty($series) && ($navigation['previous'] || $navigation['next']))
    <aside
        {{ $attributes->class(['rounded-2xl border border-cream-300/60 bg-cream-50 p-5 dark:border-neutral-800 dark:bg-neutral-900']) }}
        aria-label="{{ __('Series navigation', 'sage') }}">
        <div class="flex flex-col gap-1">
            <x-bento.eyebrow class="text-neon-600 dark:text-neon-300">
                {{ sprintf(__('Part %1$s of %2$s', 'sage'), $navigation['position'], $navigation['total']) }}
            </x-bento.eyebrow>

            <a href="{{ get_term_link($series[0]) }}"
                class="w-fit text-lg font-bold text-neutral-900 transition hover:text-neon-600 dark:text-neutral-100 dark:hover:text-neon-300">
                {{ $series[0]->name }}
            </a>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
            @if ($navigation['previous'])
                <a href="{{ get_permalink($navigation['previous']) }}"
                    class="rounded-xl border border-cream-300/60 p-3 text-sm text-neutral-600 transition hover:border-neon-400 hover:text-neutral-900 dark:border-neutral-800 dark:text-neutral-300 dark:hover:text-neutral-100">
                    <span class="block text-xs uppercase tracking-wider">{{ __('Previous', 'sage') }}</span>
                    <span class="mt-1 block font-semibold">{{ get_the_title($navigation['previous']) }}</span>
                </a>
            @else
                <span class="hidden sm:block"></span>
            @endif

            @if ($navigation['next'])
                <a href="{{ get_permalink($navigation['next']) }}"
                    class="rounded-xl border border-cream-300/60 p-3 text-right text-sm text-neutral-600 transition hover:border-neon-400 hover:text-neutral-900 dark:border-neutral-800 dark:text-neutral-300 dark:hover:text-neutral-100">
                    <span class="block text-xs uppercase tracking-wider">{{ __('Next in series', 'sage') }}</span>
                    <span class="mt-1 block font-semibold">{{ get_the_title($navigation['next']) }}</span>
                </a>
            @endif
        </div>
    </aside>
@endif
