<?php

/**
 * Theme filters.
 */

namespace App;

function luisdev_seo_fallback_description(): string
{
    if (is_front_page()) {
        return trim(get_bloginfo('description'))
            ?: __('Personal portfolio of Luis Gudmalin, a web developer sharing selected work, experiments, and current projects.', 'sage');
    }

    if (is_singular()) {
        $content = has_excerpt() ? get_the_excerpt() : get_the_content();
        $description = wp_trim_words(wp_strip_all_tags((string) $content), 28);

        return $description
            ?: sprintf(__('Read “%s” by Luis Gudmalin.', 'sage'), get_the_title());
    }

    if (is_home()) {
        $postsPageId = (int) get_option('page_for_posts');
        $description = $postsPageId
            ? get_post_field('post_content', $postsPageId)
            : '';

        return wp_trim_words(wp_strip_all_tags((string) $description), 28)
            ?: __('Web development, projects, and learning notes from Luis Gudmalin.', 'sage');
    }

    if (is_author()) {
        $bio = get_the_author_meta('description');

        return $bio
            ? wp_trim_words(wp_strip_all_tags($bio), 28)
            : sprintf(__('Posts and updates by %s.', 'sage'), get_the_author());
    }

    $description = wp_strip_all_tags((string) get_the_archive_description());

    return $description
        ? wp_trim_words($description, 28)
        : sprintf(__('%s from Luis Gudmalin.', 'sage'), get_the_archive_title());
}

/**
 * Provide intentional document titles and crawl directives.
 *
 * @return string
 */
add_filter('pre_get_document_title', function ($title) {
    if (! defined('WPSEO_VERSION') && is_front_page()) {
        return 'Luis Gudmalin — Web Developer';
    }

    return $title;
});

/**
 * Fill the front-page defaults when Yoast owns the head markup.
 *
 * @return string
 */
add_filter('wpseo_title', function ($title) {
    if (
        is_front_page()
        && ! get_post_meta(get_queried_object_id(), '_yoast_wpseo_title', true)
    ) {
        return 'Luis Gudmalin — Web Developer';
    }

    return $title;
});

add_filter('wpseo_opengraph_title', function ($title) {
    if (
        is_front_page()
        && ! get_post_meta(get_queried_object_id(), '_yoast_wpseo_opengraph-title', true)
    ) {
        return 'Luis Gudmalin — Web Developer';
    }

    return $title;
});

add_filter('wpseo_twitter_title', function ($title) {
    if (
        is_front_page()
        && ! get_post_meta(get_queried_object_id(), '_yoast_wpseo_twitter-title', true)
    ) {
        return 'Luis Gudmalin — Web Developer';
    }

    return $title;
});

add_filter('wpseo_metadesc', function ($description) {
    if (! $description && ! is_search() && ! is_404()) {
        return luisdev_seo_fallback_description();
    }

    return $description;
});

add_filter('wpseo_opengraph_desc', function ($description) {
    if (! $description && ! is_search() && ! is_404()) {
        return luisdev_seo_fallback_description();
    }

    return $description;
});

add_filter('wpseo_twitter_description', function ($description) {
    if (! $description && ! is_search() && ! is_404()) {
        return luisdev_seo_fallback_description();
    }

    return $description;
});

add_filter('wp_robots', function ($robots) {
    if (! defined('WPSEO_VERSION') && (is_404() || is_search())) {
        $robots['noindex'] = true;
        $robots['follow'] = true;
    }

    return $robots;
});

/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return ' &hellip;';
});

/**
 * Remove unused front-page WordPress assets and global anchor overrides.
 */
add_action('wp_enqueue_scripts', function () {
    wp_dequeue_style('global-styles');
    wp_deregister_style('global-styles');

    if (is_front_page()) {
        wp_dequeue_style('wp-block-library');
        wp_deregister_style('wp-block-library');
        wp_dequeue_style('wp-block-library-theme');
        wp_deregister_style('wp-block-library-theme');

        wp_dequeue_style('hostinger-reach-subscription-block');
        wp_deregister_style('hostinger-reach-subscription-block');
        wp_dequeue_script('hostinger-reach-embed');
        wp_deregister_script('hostinger-reach-embed');
    }
}, 100);

add_filter('wp_resource_hints', function ($urls, $relationType) {
    if (
        ! is_front_page()
        || ! in_array($relationType, ['dns-prefetch', 'preconnect'], true)
    ) {
        return $urls;
    }

    return array_values(array_filter($urls, function ($url) {
        $href = is_array($url) ? ($url['href'] ?? '') : $url;

        return ! str_contains((string) $href, 'cdn-reach.hostinger.com');
    }));
}, 100, 2);

/**
 * Strip the default prefix (e.g. "Category:", "Tag:") from archive titles so
 * templates can display a clean term name alongside their own context label.
 *
 * @return string
 */
add_filter('get_the_archive_title', function ($title) {
    return preg_replace('/^[^:]+:\s*/', '', $title);
});

/**
 * Use a larger, cleaner excerpt length for card summaries.
 *
 * @return int
 */
add_filter('excerpt_length', function () {
    return 24;
});
