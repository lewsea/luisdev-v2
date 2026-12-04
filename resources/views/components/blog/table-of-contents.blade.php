@props([
    'headings' => [],
])

@if (count($headings) >= 2)
    <details
        class="not-prose rounded-2xl border border-cream-300/60 bg-cream-50 p-5 dark:border-neutral-800 dark:bg-neutral-900"
        data-table-of-contents open>
        <summary class="cursor-pointer list-none text-sm font-bold text-neutral-900 dark:text-neutral-100">
            {{ __('On this page', 'sage') }}
        </summary>

        <ol class="mt-4 space-y-2" aria-label="{{ __('Article sections', 'sage') }}">
            @foreach ($headings as $heading)
                <li @class(['pl-5' => $heading['level'] === 3])>
                    <a href="#{{ $heading['id'] }}"
                        class="block rounded-md py-0.5 text-sm leading-snug text-neutral-600 transition hover:text-neon-600 dark:text-neutral-400 dark:hover:text-neon-300"
                        data-toc-link="{{ $heading['id'] }}">
                        {{ $heading['text'] }}
                    </a>
                </li>
            @endforeach
        </ol>
    </details>
@endif
