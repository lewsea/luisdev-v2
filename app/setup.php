<?php

/**
 * Theme setup.
 */

namespace App;

use Illuminate\Support\Facades\Vite;

/**
 * Use the theme's canonical output consistently.
 *
 * @return void
 */
add_action('wp', function () {
    if (! defined('WPSEO_VERSION')) {
        remove_action('wp_head', 'rel_canonical');
    }
});

/**
 * Remove WordPress emoji replacement and its external asset requests.
 *
 * @return void
 */
add_action('init', function () {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
});

/**
 * Register blog-specific taxonomies and block-pattern organization.
 *
 * @return void
 */
add_action('init', function () {
    register_taxonomy('series', ['post'], [
        'labels' => [
            'name' => __('Series', 'sage'),
            'singular_name' => __('Series', 'sage'),
            'search_items' => __('Search series', 'sage'),
            'all_items' => __('All series', 'sage'),
            'edit_item' => __('Edit series', 'sage'),
            'view_item' => __('View series', 'sage'),
            'update_item' => __('Update series', 'sage'),
            'add_new_item' => __('Add new series', 'sage'),
            'new_item_name' => __('New series name', 'sage'),
            'menu_name' => __('Series', 'sage'),
        ],
        'description' => __('Groups related articles that should be read in sequence.', 'sage'),
        'public' => true,
        'hierarchical' => true,
        'show_in_rest' => true,
        'show_admin_column' => true,
        'show_tagcloud' => false,
        'rewrite' => [
            'slug' => 'series',
            'with_front' => false,
        ],
    ]);

    if (function_exists('register_block_pattern_category')) {
        register_block_pattern_category('luisdev-blog', [
            'label' => __('LuisDev blog', 'sage'),
            'description' => __('Reusable patterns for technical articles and project notes.', 'sage'),
        ]);
    }
});

/**
 * Resolve the production Google Tag Manager container.
 */
function luisdev_gtm_id(): string
{
    $containerId = defined('LUISDEV_GTM_ID')
        ? (string) constant('LUISDEV_GTM_ID')
        : 'GTM-NK2CXS8T';

    return preg_match('/^GTM-[A-Z0-9]+$/', $containerId)
        ? $containerId
        : 'GTM-NK2CXS8T';
}

/**
 * Keep production analytics out of local, preview, and automated contexts.
 */
function luisdev_gtm_enabled(): bool
{
    $host = wp_parse_url(home_url('/'), PHP_URL_HOST);
    $isLocalHost = ! $host
        || in_array($host, ['localhost', '127.0.0.1'], true)
        || str_ends_with($host, '.local');

    $enabled = ! $isLocalHost
        && wp_get_environment_type() === 'production'
        && ! is_admin()
        && ! is_feed()
        && ! is_preview()
        && ! is_customize_preview()
        && ! wp_doing_ajax()
        && ! wp_doing_cron()
        && ($_SERVER['HTTP_DNT'] ?? '0') !== '1';

    return (bool) apply_filters('luisdev_gtm_enabled', $enabled);
}

/**
 * Load GTM after initial rendering while keeping the data layer available early.
 *
 * @return void
 */
add_action('wp_enqueue_scripts', function () {
    if (! luisdev_gtm_enabled()) {
        return;
    }

    $containerId = luisdev_gtm_id();
    $containerUrl = add_query_arg(
        'id',
        rawurlencode($containerId),
        'https://www.googletagmanager.com/gtm.js'
    );

    $containerUrl = wp_json_encode(esc_url_raw($containerUrl), JSON_UNESCAPED_SLASHES);
    $loader = <<<'JS'
window.dataLayer = window.dataLayer || [];
window.gtag = window.gtag || function () {
    window.dataLayer.push(arguments);
};
window.dataLayer.push({
    'gtm.start': Date.now(),
    event: 'gtm.js'
});
window.gtag('js', new Date());

var loadGtm = function () {
    if (document.documentElement.dataset.gtmLoaded) {
        return;
    }

    document.documentElement.dataset.gtmLoaded = 'true';

    var script = document.createElement('script');
    script.async = true;
    script.src = %s;
    document.head.appendChild(script);
};

var scheduleGtm = function () {
    window.setTimeout(function () {
        if ('requestIdleCallback' in window) {
            window.requestIdleCallback(loadGtm, { timeout: 2000 });
        } else {
            loadGtm();
        }
    }, 500);
};

if (document.readyState === 'complete') {
    scheduleGtm();
} else {
    window.addEventListener('load', scheduleGtm, { once: true });
}
JS;

    wp_register_script('luisdev-gtm', false, [], null, ['in_footer' => false]);
    wp_add_inline_script('luisdev-gtm', sprintf($loader, $containerUrl));
    wp_enqueue_script('luisdev-gtm');
});

/**
 * Add the standard no-script GTM fallback immediately after the body opens.
 *
 * @return void
 */
add_action('wp_body_open', function () {
    if (! luisdev_gtm_enabled()) {
        return;
    }

    $url = add_query_arg(
        'id',
        luisdev_gtm_id(),
        'https://www.googletagmanager.com/ns.html'
    );

    printf(
        '<noscript><iframe src="%1$s" height="0" width="0" style="display:none;visibility:hidden" aria-hidden="true" tabindex="-1" title="%2$s"></iframe></noscript>',
        esc_url($url),
        esc_attr__('Google Tag Manager', 'sage')
    );
}, 1);

/**
 * Avoid exposing the application framework in response headers.
 *
 * @return void
 */
add_action('send_headers', function () {
    header_remove('X-Powered-By');
});

/**
 * Inject styles into the block editor.
 *
 * @return array
 */
add_filter('block_editor_settings_all', function ($settings) {
    $style = Vite::asset('resources/css/editor.css');

    $settings['styles'][] = [
        'css' => "@import url('{$style}')",
    ];

    return $settings;
});

/**
 * Inject scripts into the block editor.
 *
 * @return void
 */
add_action('admin_head', function () {
    if (! get_current_screen()?->is_block_editor()) {
        return;
    }

    if (! Vite::isRunningHot()) {
        $dependencies = json_decode(Vite::content('editor.deps.json'));

        foreach ($dependencies as $dependency) {
            if (! wp_script_is($dependency)) {
                wp_enqueue_script($dependency);
            }
        }
    }
    echo Vite::withEntryPoints([
        'resources/js/editor.js',
    ])->toHtml();
});

/**
 * Use the generated theme.json file.
 *
 * @return string
 */
add_filter('theme_file_path', function ($path, $file) {
    return $file === 'theme.json'
        ? public_path('build/assets/theme.json')
        : $path;
}, 10, 2);

/**
 * Disable on-demand block asset loading.
 *
 * @link https://core.trac.wordpress.org/ticket/61965
 */
add_filter('should_load_separate_core_block_assets', '__return_false');

/**
 * Register the initial theme setup.
 *
 * @return void
 */
add_action('after_setup_theme', function () {
    /**
     * Disable full-site editing support.
     *
     * @link https://wptavern.com/gutenberg-10-5-embeds-pdfs-adds-verse-block-color-options-and-introduces-new-patterns
     */
    remove_theme_support('block-templates');

    /**
     * Register the navigation menus.
     *
     * @link https://developer.wordpress.org/reference/functions/register_nav_menus/
     */
    register_nav_menus([
        'primary_navigation' => __('Primary Navigation', 'sage'),
    ]);

    /**
     * Disable the default block patterns.
     *
     * @link https://developer.wordpress.org/block-editor/developers/themes/theme-support/#disabling-the-default-block-patterns
     */
    remove_theme_support('core-block-patterns');

    /**
     * Enable plugins to manage the document title.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#title-tag
     */
    add_theme_support('title-tag');

    /**
     * Advertise and expose the site's native RSS feeds.
     */
    add_theme_support('automatic-feed-links');

    /**
     * Enable post thumbnail support.
     *
     * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
     */
    add_theme_support('post-thumbnails');
    add_image_size('blog-card', 720, 405, true);
    add_image_size('blog-featured', 1600, 1000, false);
    add_image_size('blog-social', 1200, 630, true);

    /**
     * Enable responsive embed support.
     *
     * @link https://developer.wordpress.org/block-editor/how-to-guides/themes/theme-support/#responsive-embedded-content
     */
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');

    /**
     * Enable HTML5 markup support.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#html5
     */
    add_theme_support('html5', [
        'caption',
        'comment-form',
        'comment-list',
        'gallery',
        'search-form',
        'script',
        'style',
    ]);

    /**
     * Enable selective refresh for widgets in customizer.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#customize-selective-refresh-widgets
     */
    add_theme_support('customize-selective-refresh-widgets');
}, 20);

/**
 * Register the theme sidebars.
 *
 * @return void
 */
add_action('widgets_init', function () {
    $config = [
        'before_widget' => '<section class="widget %1$s %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ];

    register_sidebar([
        'name' => __('Primary', 'sage'),
        'id' => 'sidebar-primary',
    ] + $config);

    register_sidebar([
        'name' => __('Footer', 'sage'),
        'id' => 'sidebar-footer',
    ] + $config);
});
