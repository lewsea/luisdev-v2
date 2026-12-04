@if (!post_password_required())
    <section id="comments" class="comments mt-14 border-t border-cream-300/60 pt-10 dark:border-neutral-800">
        @if ($responses())
            <h2 class="text-2xl font-bold tracking-tight text-neutral-900 dark:text-neutral-100">
                {!! $title !!}
            </h2>

            <ol class="comment-list mt-6 space-y-5">
                {!! $responses !!}
            </ol>

            @if ($paginated())
                <nav class="mt-8" aria-label="{{ __('Comment pagination', 'sage') }}">
                    <ul class="flex flex-wrap items-center justify-between gap-3">
                        @if ($previous())
                            <li
                                class="rounded-xl border border-cream-300/60 bg-cream-50 px-4 py-2 text-sm font-medium dark:border-neutral-800 dark:bg-neutral-900">
                                {!! $previous !!}
                            </li>
                        @endif

                        @if ($next())
                            <li
                                class="rounded-xl border border-cream-300/60 bg-cream-50 px-4 py-2 text-sm font-medium dark:border-neutral-800 dark:bg-neutral-900">
                                {!! $next !!}
                            </li>
                        @endif
                    </ul>
                </nav>
            @endif
        @endif

        @if ($closed())
            <x-alert type="warning">
                {!! __('Comments are closed.', 'sage') !!}
            </x-alert>
        @endif

        @php
            comment_form([
                'class_form' => 'comment-form',
                'title_reply' => __('Leave a comment', 'sage'),
                'title_reply_to' => __('Reply to %s', 'sage'),
                'label_submit' => __('Post comment', 'sage'),
                'class_submit' =>
                    'inline-flex min-h-11 items-center justify-center rounded-xl bg-neon-400 px-5 py-2.5 text-sm font-semibold text-neutral-900 transition hover:shadow-[0_0_24px_-5px_var(--color-neon-400)]',
                'title_reply_before' =>
                    '<h3 id="reply-title" class="text-xl font-bold tracking-tight text-neutral-900 dark:text-neutral-100">',
                'title_reply_after' => '</h3>',
                'comment_notes_before' =>
                    '<p class="comment-notes text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">' .
                    __('Your email address will not be published. Required fields are marked *.', 'sage') .
                    '</p>',
                'comment_notes_after' => '',
                'must_log_in' =>
                    '<p class="must-log-in rounded-2xl border border-cream-300/60 bg-cream-50 p-5 text-sm leading-relaxed text-neutral-600 dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-300">' .
                    sprintf(
                        __('You must be <a href="%s">logged in</a> to post a comment.', 'sage'),
                        esc_url(wp_login_url(get_permalink()))
                    ) .
                    '</p>',
            ]);
        @endphp
    </section>
@endif
