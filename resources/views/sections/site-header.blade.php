@php
    $postsPageId = (int) get_option('page_for_posts');
    $blogUrl = $postsPageId ? get_permalink($postsPageId) : home_url('/');
@endphp

<header
    class="sticky top-0 z-40 border-b border-cream-300/60 bg-cream-100/80 backdrop-blur-xl transition-colors dark:border-neutral-800 dark:bg-neutral-950/80">
    <div class="mx-auto flex w-full max-w-5xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ home_url('/') }}"
            class="inline-flex items-center gap-2 text-base font-bold tracking-tight text-neutral-900 transition hover:text-neon-600 dark:text-neutral-100 dark:hover:text-neon-300">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-neon-400 text-neutral-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"
                    aria-hidden="true">
                    <path
                        d="M11.47 3.84a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 1-1.06 1.06l-.44-.44v6.6a1.5 1.5 0 0 1-1.5 1.5h-3.75a.75.75 0 0 1-.75-.75V16.5a.75.75 0 0 0-.75-.75h-1.5a.75.75 0 0 0-.75.75v3.75a.75.75 0 0 1-.75.75H5.78a1.5 1.5 0 0 1-1.5-1.5v-6.6l-.44.44a.75.75 0 0 1-1.06-1.06l8.69-8.69Z" />
                </svg>
            </span>
            {!! $siteName !!}
        </a>

        <nav class="flex items-center gap-2" aria-label="{{ __('Primary', 'sage') }}">
            @if (has_nav_menu('primary_navigation'))
                {!! wp_nav_menu([
                    'theme_location' => 'primary_navigation',
                    'menu_class' => 'hidden items-center gap-1 sm:flex',
                    'container' => false,
                    'echo' => false,
                    'items_wrap' => '<ul class="%2$s">%3$s</ul>',
                    'link_before' =>
                        '<span class="rounded-lg px-3 py-1.5 text-sm font-medium text-neutral-600 transition hover:bg-cream-200 hover:text-neutral-900 dark:text-neutral-300 dark:hover:bg-neutral-800 dark:hover:text-neutral-100">',
                    'link_after' => '</span>',
                ]) !!}
            @endif

            <a href="{{ $blogUrl }}"
                class="inline-flex min-h-11 items-center rounded-xl px-3 text-sm font-semibold text-neutral-700 transition hover:bg-cream-200 hover:text-neutral-900 sm:hidden dark:text-neutral-300 dark:hover:bg-neutral-800 dark:hover:text-neutral-100">
                {{ __('Blog', 'sage') }}
            </a>

            <a href="{{ home_url('/?s=') }}"
                class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-cream-300/60 bg-cream-50 text-neutral-700 shadow-sm transition hover:bg-cream-200 dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-200 dark:hover:bg-neutral-800"
                aria-label="{{ __('Search the blog', 'sage') }}" title="{{ __('Search the blog', 'sage') }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </a>

            <x-bento.theme-toggle />
        </nav>
    </div>
</header>
