<?php

namespace App\View\Composers;

use Illuminate\Support\Facades\Vite;
use Roots\Acorn\View\Composer;

class Seo extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        '*',
    ];

    public function with(): array
    {
        if (defined('WPSEO_VERSION')) {
            return [
                'seo' => [],
            ];
        }

        $title = wp_strip_all_tags(wp_get_document_title());
        $description = $this->description();
        $image = $this->image();
        $canonical = $this->canonical();

        return [
            'seo' => [
                'title' => $title,
                'description' => $description,
                'canonical' => $canonical,
                'type' => is_singular('post') ? 'article' : 'website',
                'image' => $image,
                'structuredData' => wp_json_encode(
                    $this->structuredData($description, $image, $canonical),
                    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
                ),
            ],
        ];
    }

    protected function description(): string
    {
        if (is_front_page()) {
            return trim(get_bloginfo('description'))
                ?: __('Personal portfolio of Luis Gudmalin, a web developer sharing selected work, experiments, and current projects.', 'sage');
        }

        if (is_singular()) {
            $excerpt = has_excerpt() ? get_the_excerpt() : get_the_content();
            $description = wp_trim_words(wp_strip_all_tags((string) $excerpt), 32);

            return $description
                ?: sprintf(__('Read "%s" by Luis Gudmalin.', 'sage'), get_the_title());
        }

        if (is_author()) {
            $description = get_the_author_meta('description');

            return $description
                ? wp_trim_words(wp_strip_all_tags($description), 32)
                : sprintf(__('Posts and updates by %s.', 'sage'), get_the_author());
        }

        if (is_search()) {
            return sprintf(
                __('Search results for "%s" on %s.', 'sage'),
                get_search_query(),
                get_bloginfo('name')
            );
        }

        if (is_404()) {
            return __('The requested page could not be found.', 'sage');
        }

        $description = wp_strip_all_tags(get_the_archive_description());

        return $description
            ?: sprintf(__('%s from Luis Gudmalin.', 'sage'), get_the_archive_title());
    }

    protected function image(): array
    {
        if (is_singular() && has_post_thumbnail()) {
            $attachment = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');

            if ($attachment) {
                return [
                    'url' => $attachment[0],
                    'width' => (int) $attachment[1],
                    'height' => (int) $attachment[2],
                    'alt' => get_the_title(),
                ];
            }
        }

        if ($siteIcon = get_site_icon_url(512)) {
            return [
                'url' => $siteIcon,
                'width' => 512,
                'height' => 512,
                'alt' => get_bloginfo('name'),
            ];
        }

        return [
            'url' => Vite::asset('resources/images/luis-gudmalin.webp'),
            'width' => 384,
            'height' => 384,
            'alt' => __('Luis Gudmalin', 'sage'),
        ];
    }

    protected function canonical(): ?string
    {
        if (is_404() || is_search()) {
            return null;
        }

        if (is_front_page()) {
            $url = home_url('/');
        } elseif (is_singular()) {
            $url = get_permalink();
        } elseif (is_author()) {
            $url = get_author_posts_url(get_queried_object_id());
        } elseif (is_category() || is_tag() || is_tax()) {
            $url = get_term_link(get_queried_object());
        } elseif (is_post_type_archive()) {
            $url = get_post_type_archive_link(get_post_type());
        } else {
            $url = home_url(add_query_arg([], $GLOBALS['wp']->request ?? ''));
        }

        if (is_wp_error($url) || ! $url) {
            return null;
        }

        $page = max(1, (int) get_query_var('paged'));

        return $page > 1 ? get_pagenum_link($page) : $url;
    }

    protected function structuredData(string $description, array $image, ?string $canonical): array
    {
        $person = [
            '@type' => 'Person',
            '@id' => home_url('/#person'),
            'name' => 'Luis Gudmalin',
            'url' => home_url('/'),
            'image' => $image['url'],
            'jobTitle' => 'Web Developer',
            'sameAs' => [
                'https://github.com/lewsea',
                'https://www.linkedin.com/in/luis-gudmalin-8b0349195/',
            ],
        ];

        $website = [
            '@type' => 'WebSite',
            '@id' => home_url('/#website'),
            'url' => home_url('/'),
            'name' => get_bloginfo('name'),
            'description' => __('Personal portfolio and selected work by Luis Gudmalin.', 'sage'),
            'inLanguage' => get_bloginfo('language'),
            'publisher' => ['@id' => home_url('/#person')],
        ];

        $graph = [$website, $person];

        if (is_singular('post') && $canonical) {
            $graph[] = [
                '@type' => 'BlogPosting',
                '@id' => $canonical.'#article',
                'headline' => get_the_title(),
                'description' => $description,
                'image' => $image['url'],
                'datePublished' => get_post_time('c', true),
                'dateModified' => get_post_modified_time('c', true),
                'mainEntityOfPage' => ['@id' => $canonical],
                'author' => ['@id' => home_url('/#person')],
                'publisher' => ['@id' => home_url('/#person')],
                'inLanguage' => get_bloginfo('language'),
            ];
        } elseif ($canonical) {
            $graph[] = [
                '@type' => is_front_page() ? 'ProfilePage' : 'WebPage',
                '@id' => $canonical,
                'url' => $canonical,
                'name' => wp_strip_all_tags(wp_get_document_title()),
                'description' => $description,
                'isPartOf' => ['@id' => home_url('/#website')],
                'about' => ['@id' => home_url('/#person')],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    }
}
