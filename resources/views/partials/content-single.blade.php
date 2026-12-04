@php($article = $article())

@unless (post_password_required())
    <x-blog.reading-progress />
@endunless

<article @php(post_class('mx-auto w-full max-w-5xl'))>
    <header class="mx-auto flex w-full max-w-3xl flex-col gap-5">
        <x-blog.breadcrumbs />

        <div class="flex flex-wrap items-center gap-3">
            @if ($article['primary_category'])
                <a href="{{ get_category_link($article['primary_category']) }}"
                    class="inline-flex min-h-8 items-center rounded-full bg-neon-400 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-neutral-900 transition hover:shadow-[0_0_20px_-4px_var(--color-neon-400)]">
                    {{ $article['primary_category']->name }}
                </a>
            @endif

            @if (!empty($article['series']))
                <a href="{{ get_term_link($article['series'][0]) }}"
                    class="inline-flex min-h-8 items-center rounded-full border border-neon-400/50 bg-neon-400/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-neon-600 transition hover:bg-neon-400 hover:text-neutral-900 dark:text-neon-300 dark:hover:text-neutral-900">
                    {{ $article['series'][0]->name }}
                </a>
            @endif

            <span class="text-xs text-neutral-500 dark:text-neutral-400">
                {{ sprintf(__('%s min read', 'sage'), $article['reading_time']) }}
            </span>
        </div>

        <h1
            class="text-balance text-3xl font-bold leading-tight tracking-tight text-neutral-900 sm:text-5xl dark:text-neutral-100">
            {{ get_the_title() }}
        </h1>

        @php($authorId = (int) get_the_author_meta('ID'))
        <div class="flex flex-wrap items-center gap-x-4 gap-y-3 border-b border-cream-300/60 pb-6 dark:border-neutral-800">
            <img src="{{ get_avatar_url($authorId, ['size' => 96]) }}" alt="{{ get_the_author() }}" width="48"
                height="48" loading="lazy" decoding="async"
                class="h-12 w-12 rounded-full object-cover ring-2 ring-cream-200 dark:ring-neutral-800">

            <div class="flex min-w-0 flex-col text-sm">
                <a href="{{ get_author_posts_url($authorId) }}"
                    class="font-semibold text-neutral-900 transition hover:text-neon-600 dark:text-neutral-100 dark:hover:text-neon-300">
                    {{ get_the_author() }}
                </a>
                <div class="flex flex-wrap items-center gap-1.5 text-neutral-500 dark:text-neutral-400">
                    <time datetime="{{ get_post_time('c', true) }}">{{ get_the_date() }}</time>
                    @if (get_the_modified_date() !== get_the_date())
                        <span aria-hidden="true">&middot;</span>
                        <span>{{ sprintf(__('Updated %s', 'sage'), get_the_modified_date()) }}</span>
                    @endif
                </div>
            </div>
        </div>
    </header>

    @if (has_post_thumbnail())
        <figure class="mx-auto mt-8 w-full overflow-hidden rounded-2xl border border-cream-300/60 bg-cream-50 dark:border-neutral-800 dark:bg-neutral-900">
            {!! get_the_post_thumbnail(null, 'blog-featured', [
                'class' => 'h-auto w-full object-cover',
                'sizes' => '(min-width: 1024px) 960px, 100vw',
                'loading' => 'eager',
                'decoding' => 'async',
            ]) !!}

            @if ($article['caption'])
                <figcaption
                    class="border-t border-cream-300/60 px-5 py-3 text-center text-sm italic text-neutral-500 dark:border-neutral-800 dark:text-neutral-400">
                    {{ $article['caption'] }}
                </figcaption>
            @endif
        </figure>
    @endif

    <div @class([
        'mx-auto mt-10 grid w-full gap-10',
        'lg:grid-cols-[14rem_minmax(0,48rem)]' => count($article['headings']) >= 2 && !post_password_required(),
        'max-w-3xl' => count($article['headings']) < 2 || post_password_required(),
    ])>
        @if (count($article['headings']) >= 2 && !post_password_required())
            <aside class="lg:sticky lg:top-24 lg:self-start">
                <x-blog.table-of-contents :headings="$article['headings']" />
            </aside>
        @endif

        <div class="min-w-0" data-reading-article>
            @if (post_password_required())
                <div class="prose max-w-none">
                    {!! get_the_password_form() !!}
                </div>
            @else
                <div class="prose max-w-none" data-article-content>
                    {!! $article['content'] !!}
                </div>
            @endif

            @if (!empty($article['tags']) && !post_password_required())
                <div class="mt-8 flex flex-wrap gap-2" aria-label="{{ __('Post tags', 'sage') }}">
                    @foreach ($article['tags'] as $tag)
                        <a href="{{ get_term_link($tag) }}"
                            class="inline-flex min-h-9 items-center rounded-full border border-cream-300/60 bg-cream-50 px-3 py-1 text-xs font-medium text-neutral-600 transition hover:border-neon-400 hover:text-neon-600 dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-400 dark:hover:text-neon-300">
                            #{{ $tag->name }}
                        </a>
                    @endforeach
                </div>
            @endif

            @if ($pagination())
                <footer class="mt-8">
                    <nav class="page-nav flex flex-wrap items-center gap-2 text-sm"
                        aria-label="{{ __('Article pages', 'sage') }}">
                        {!! $pagination !!}
                    </nav>
                </footer>
            @endif

            @unless (post_password_required())
                <x-blog.series-navigation class="mt-10" :series="$article['series']"
                    :navigation="$article['series_navigation']" />
                <x-blog.share-actions class="mt-10" :url="get_permalink()" :title="get_the_title()" />
            @endunless
        </div>
    </div>

    @unless (post_password_required())
        @if ($bio = get_the_author_meta('description', $authorId))
            <aside
                class="mx-auto mt-12 flex w-full max-w-3xl flex-col gap-4 rounded-2xl border border-cream-300/60 bg-cream-50 p-6 sm:flex-row dark:border-neutral-800 dark:bg-neutral-900">
                <img src="{{ get_avatar_url($authorId, ['size' => 128]) }}" alt="{{ get_the_author() }}"
                    width="64" height="64" loading="lazy" decoding="async"
                    class="h-16 w-16 shrink-0 rounded-2xl object-cover ring-2 ring-cream-200 dark:ring-neutral-800">
                <div class="flex flex-col gap-1">
                    <x-bento.eyebrow class="text-neon-600 dark:text-neon-300">
                        {{ __('Written by', 'sage') }}
                    </x-bento.eyebrow>
                    <a href="{{ get_author_posts_url($authorId) }}"
                        class="text-lg font-bold text-neutral-900 transition hover:text-neon-600 dark:text-neutral-100 dark:hover:text-neon-300">
                        {{ get_the_author() }}
                    </a>
                    <p class="text-sm leading-relaxed text-neutral-600 dark:text-neutral-400">{{ $bio }}</p>
                </div>
            </aside>
        @endif

        <div class="mx-auto w-full max-w-3xl">
            @include('partials.post-navigation')
        </div>
    @endunless

    @unless (post_password_required())
        <x-blog.related-posts :posts="$article['related_posts']" />
    @endunless

    <div class="mx-auto w-full max-w-3xl">
        @php(comments_template())
    </div>
</article>
