<?php

namespace App\Support;

use WP_Post;
use WP_Term;

final class Blog
{
    private const WORDS_PER_MINUTE = 225;

    /**
     * @return array{
     *     content: string,
     *     headings: array<int, array{id: string, level: int, text: string}>,
     *     reading_time: int,
     *     primary_category: ?WP_Term,
     *     categories: array<int, WP_Term>,
     *     tags: array<int, WP_Term>,
     *     series: array<int, WP_Term>,
     *     series_navigation: array{previous: ?WP_Post, next: ?WP_Post, position: ?int, total: int},
     *     related_posts: array<int, WP_Post>,
     *     caption: string
     * }
     */
    public static function article(?WP_Post $post = null): array
    {
        $post = $post ?: get_post();

        if (! $post) {
            return [
                'content' => '',
                'headings' => [],
                'reading_time' => 1,
                'primary_category' => null,
                'categories' => [],
                'tags' => [],
                'series' => [],
                'series_navigation' => [
                    'previous' => null,
                    'next' => null,
                    'position' => null,
                    'total' => 0,
                ],
                'related_posts' => [],
                'caption' => '',
            ];
        }

        $content = '';
        $headings = [];

        if (! post_password_required($post)) {
            $rawContent = str_replace(']]>', ']]&gt;', get_the_content(null, false, $post));
            [$content, $headings] = self::prepareContent(apply_filters('the_content', $rawContent));
        }

        $categories = self::termsFor($post, 'category');
        $tags = self::termsFor($post, 'post_tag');
        $series = self::termsFor($post, 'series');

        return [
            'content' => $content,
            'headings' => $headings,
            'reading_time' => self::readingTime($post),
            'primary_category' => $categories[0] ?? null,
            'categories' => $categories,
            'tags' => $tags,
            'series' => $series,
            'series_navigation' => self::seriesNavigation($post, $series[0] ?? null),
            'related_posts' => self::relatedPosts($post, $categories, $tags, $series),
            'caption' => (string) wp_get_attachment_caption(get_post_thumbnail_id($post)),
        ];
    }

    public static function readingTime(?WP_Post $post = null): int
    {
        $post = $post ?: get_post();

        if (! $post) {
            return 1;
        }

        $text = trim(wp_strip_all_tags((string) $post->post_content, true));
        $wordCount = (int) preg_match_all('/[\p{L}\p{N}]+/u', $text);

        if ($wordCount === 0 && $text !== '') {
            $wordCount = max(1, mb_strlen($text));
        }

        return max(1, (int) ceil($wordCount / self::WORDS_PER_MINUTE));
    }

    public static function primaryCategory(?WP_Post $post = null): ?WP_Term
    {
        $categories = self::termsFor($post ?: get_post(), 'category');

        return $categories[0] ?? null;
    }

    /**
     * @return array<int, WP_Term>
     */
    public static function categoriesFor(?WP_Post $post = null): array
    {
        return self::termsFor($post ?: get_post(), 'category');
    }

    /**
     * @return array<int, WP_Term>
     */
    public static function tagsFor(?WP_Post $post = null): array
    {
        return self::termsFor($post ?: get_post(), 'post_tag');
    }

    /**
     * @return array<int, WP_Term>
     */
    public static function seriesFor(?WP_Post $post = null): array
    {
        return self::termsFor($post ?: get_post(), 'series');
    }

    /**
     * @return array{id: string, level: int, text: string}
     */
    private static function headingFromMatch(string $inner, string $attributes, int $level, array &$usedIds): array
    {
        $text = trim(preg_replace(
            '/\s+/u',
            ' ',
            html_entity_decode(wp_strip_all_tags($inner, true), ENT_QUOTES | ENT_HTML5, 'UTF-8')
        ) ?? '');

        $baseId = sanitize_title($text) ?: 'section';
        $id = $baseId;

        if (preg_match('/\bid\s*=\s*([\'"])(.*?)\1/i', $attributes, $idMatch)) {
            $id = trim(html_entity_decode($idMatch[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $id = $id !== '' ? $id : $baseId;
        }

        $suffix = 2;
        $candidate = $id;
        while (isset($usedIds[$candidate])) {
            $candidate = sprintf('%s-%d', $id, $suffix);
            $suffix++;
        }

        $usedIds[$candidate] = true;

        return [
            'id' => $candidate,
            'level' => $level,
            'text' => $text ?: __('Untitled section', 'sage'),
        ];
    }

    /**
     * @return array{0: string, 1: array<int, array{id: string, level: int, text: string}>}
     */
    private static function prepareContent(string $content): array
    {
        if ($content === '' || ! preg_match_all(
            '/<h([2-3])\b([^>]*)>(.*?)<\/h\1>/is',
            $content,
            $matches,
            PREG_SET_ORDER | PREG_OFFSET_CAPTURE
        )) {
            return [$content, []];
        }

        $output = '';
        $offset = 0;
        $usedIds = [];
        $headings = [];

        foreach ($matches as $match) {
            $fullMatch = $match[0][0];
            $matchOffset = $match[0][1];
            $level = (int) $match[1][0];
            $attributes = $match[2][0];
            $inner = $match[3][0];
            $heading = self::headingFromMatch($inner, $attributes, $level, $usedIds);

            if (preg_match('/\bid\s*=\s*([\'"])(.*?)\1/i', $attributes)) {
                $attributes = preg_replace(
                    '/\s+\bid\s*=\s*([\'"])(.*?)\1/i',
                    ' id="'.esc_attr($heading['id']).'"',
                    $attributes,
                    1
                ) ?? $attributes;
            } else {
                $attributes .= ' id="'.esc_attr($heading['id']).'"';
            }

            $headings[] = $heading;
            $output .= substr($content, $offset, $matchOffset - $offset);
            $output .= sprintf('<h%d%s>%s</h%d>', $level, $attributes, $inner, $level);
            $offset = $matchOffset + strlen($fullMatch);
        }

        $output .= substr($content, $offset);

        return [$output, $headings];
    }

    /**
     * @param  array<int, WP_Term>  $categories
     * @param  array<int, WP_Term>  $tags
     * @param  array<int, WP_Term>  $series
     * @return array<int, WP_Post>
     */
    private static function relatedPosts(
        WP_Post $post,
        array $categories,
        array $tags,
        array $series
    ): array {
        $limit = 3;
        $selected = [];
        $excluded = [$post->ID];

        if ($series) {
            $selected = self::mergeUniquePosts(
                $selected,
                self::queryByTerms($post, 'series', [$series[0]->term_id], $limit),
                $limit,
                $excluded
            );
        }

        if (count($selected) < $limit && $categories) {
            $selected = self::mergeUniquePosts(
                $selected,
                self::queryByTerms($post, 'category', array_map(
                    static fn (WP_Term $term): int => $term->term_id,
                    $categories
                ), $limit),
                $limit,
                $excluded
            );
        }

        if (count($selected) < $limit && $tags) {
            $selected = self::mergeUniquePosts(
                $selected,
                self::queryByTerms($post, 'post_tag', array_map(
                    static fn (WP_Term $term): int => $term->term_id,
                    $tags
                ), $limit),
                $limit,
                $excluded
            );
        }

        if (count($selected) < $limit) {
            $selected = self::mergeUniquePosts(
                $selected,
                get_posts([
                    'post_type' => 'post',
                    'post_status' => 'publish',
                    'post__not_in' => array_merge(
                        $excluded,
                        array_map(static fn (WP_Post $item): int => $item->ID, $selected)
                    ),
                    'posts_per_page' => $limit - count($selected),
                    'ignore_sticky_posts' => true,
                    'orderby' => 'date',
                    'order' => 'DESC',
                ]),
                $limit,
                $excluded
            );
        }

        return $selected;
    }

    /**
     * @return array<int, WP_Post>
     */
    private static function queryByTerms(WP_Post $post, string $taxonomy, array $termIds, int $limit): array
    {
        if (! $termIds) {
            return [];
        }

        return get_posts([
            'post_type' => 'post',
            'post_status' => 'publish',
            'post__not_in' => [$post->ID],
            'posts_per_page' => $limit,
            'ignore_sticky_posts' => true,
            'orderby' => 'date',
            'order' => 'DESC',
            'tax_query' => [[
                'taxonomy' => $taxonomy,
                'field' => 'term_id',
                'terms' => $termIds,
            ]],
        ]);
    }

    /**
     * @param  array<int, WP_Post>  $selected
     * @param  array<int, WP_Post>  $candidates
     * @param  array<int, int>  $excluded
     * @return array<int, WP_Post>
     */
    private static function mergeUniquePosts(
        array $selected,
        array $candidates,
        int $limit,
        array $excluded
    ): array {
        $used = array_fill_keys($excluded, true);

        foreach ($selected as $item) {
            $used[$item->ID] = true;
        }

        foreach ($candidates as $candidate) {
            if (isset($used[$candidate->ID])) {
                continue;
            }

            $selected[] = $candidate;
            $used[$candidate->ID] = true;

            if (count($selected) >= $limit) {
                break;
            }
        }

        return $selected;
    }

    /**
     * @return array{previous: ?WP_Post, next: ?WP_Post, position: ?int, total: int}
     */
    private static function seriesNavigation(WP_Post $post, ?WP_Term $series): array
    {
        if (! $series) {
            return [
                'previous' => null,
                'next' => null,
                'position' => null,
                'total' => 0,
            ];
        }

        $posts = get_posts([
            'post_type' => 'post',
            'post_status' => 'publish',
            'posts_per_page' => 100,
            'ignore_sticky_posts' => true,
            'orderby' => 'date',
            'order' => 'ASC',
            'tax_query' => [[
                'taxonomy' => 'series',
                'field' => 'term_id',
                'terms' => [$series->term_id],
            ]],
        ]);

        foreach ($posts as $index => $seriesPost) {
            if ((int) $seriesPost->ID !== (int) $post->ID) {
                continue;
            }

            return [
                'previous' => $posts[$index - 1] ?? null,
                'next' => $posts[$index + 1] ?? null,
                'position' => $index + 1,
                'total' => count($posts),
            ];
        }

        return [
            'previous' => null,
            'next' => null,
            'position' => null,
            'total' => count($posts),
        ];
    }

    /**
     * @return array<int, WP_Term>
     */
    private static function termsFor(?WP_Post $post, string $taxonomy): array
    {
        if (! $post || ! taxonomy_exists($taxonomy)) {
            return [];
        }

        $terms = wp_get_post_terms($post->ID, $taxonomy, ['orderby' => 'name']);

        return is_wp_error($terms) ? [] : array_values(array_filter(
            $terms,
            static fn ($term): bool => $term instanceof WP_Term
        ));
    }
}
