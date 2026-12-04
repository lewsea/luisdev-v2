<p align="center">
  <a href="https://roots.io/sage/"><img alt="Sage" src="https://cdn.roots.io/app/uploads/logo-sage.svg" height="100"></a>
</p>

<p align="center">
  <a href="https://packagist.org/packages/roots/sage"><img alt="Packagist Installs" src="https://img.shields.io/packagist/dt/roots/sage?label=projects%20created&colorB=2b3072&colorA=525ddc&style=flat-square"></a>
  <a href="https://github.com/roots/sage/actions/workflows/main.yml"><img alt="Build Status" src="https://img.shields.io/github/actions/workflow/status/roots/sage/main.yml?branch=main&logo=github&label=CI&style=flat-square"></a>
  <a href="https://twitter.com/rootswp"><img alt="Follow Roots" src="https://img.shields.io/badge/follow%20@rootswp-1da1f2?logo=twitter&logoColor=ffffff&message=&style=flat-square"></a>
  <a href="https://github.com/sponsors/roots"><img src="https://img.shields.io/badge/sponsor%20roots-525ddc?logo=github&style=flat-square&logoColor=ffffff&message=" alt="Sponsor Roots"></a>
</p>

# Sage

## luisdev operations

Build production assets from the theme directory:

```sh
npm run build
vendor/bin/pint --test
```

## Blog

The bento portfolio remains the front page. WordPress's posts page is a separate `/blog/` index.

### Required WordPress setup

1. Install and activate Yoast SEO:

   ```sh
   wp plugin install wordpress-seo --activate
   ```

2. In **Settings → Reading**, use a static page for the front page and assign the existing **Home** page as the homepage and **Blog** as the posts page.
3. Assign a menu containing Home and Blog to **Primary Navigation**.
4. Keep new comments open in **Settings → Discussion**, and enable **Users must be registered and logged in to comment**.
5. Configure Yoast's site representation as a **Person**, enable breadcrumbs, and keep attachment pages noindexed if attachment detail templates remain enabled.
6. Flush rewrites after deploying `series` taxonomy changes:

   ```sh
   wp rewrite flush --hard
   ```

The active theme falls back to its own basic metadata only when Yoast is unavailable. With Yoast active, the plugin is the sole owner of titles, canonical URLs, robots, Open Graph, Twitter cards, sitemaps, and schema.

### Editorial workflow

- Use `Series` for multi-part posts. Series receive public `/series/{slug}/` archives and previous/next navigation.
- Use categories for broad topics and tags for specific technologies.
- Write article section anchors as H2/H3 headings. The single-post template assigns stable IDs and builds a table of contents automatically; Gutenberg-provided anchors are preserved.
- Add `language-php`, `language-js`, or another language class to code output when available. The front end adds a copy button and language label without requiring JavaScript for the code itself.
- Four registered **LuisDev blog** patterns are available in the block inserter: Article intro, Technical callout, Code and notes, and Series note.
- Featured images use dedicated card and article sizes. Regenerate existing media after changing the image-size definitions.

### Blog surfaces

The theme styles the blog index, single posts, post series, categories, tags, dates, authors, search, 404 recovery, pagination, password-protected posts, attachment details, threaded comments, and RSS links. Single posts add reading time/progress, a table of contents, series navigation, share/copy controls, author attribution, previous/next links, and related posts.

Comments use WordPress core. Logged-out visitors see the login requirement instead of an anonymous form; the existing per-post **Allow comments** control can still close a discussion.

### Analytics

Google Tag Manager container `GTM-NK2CXS8T` is installed through WordPress in `app/setup.php`. Production pages receive:

- the asynchronous `gtm.js` loader with a data layer bootstrap
- the standard no-script iframe fallback
- `luisdev_interaction` events for contact, outbound profile/project, fallback, and embed activation
- a `gtag()` helper compatible with the provided container

Analytics is disabled on local hosts, non-production environments, previews, automated/admin requests, and requests carrying `DNT: 1`. To use a different container, define `LUISDEV_GTM_ID` in `wp-config.php`:

```php
define('LUISDEV_GTM_ID', 'GTM-XXXXXXX');
```

Configure Google tags, consent mode, and internal-traffic exclusions inside the GTM container; the theme deliberately does not send personal data with custom events.

**Advanced hybrid WordPress starter theme with Laravel Blade and Tailwind CSS**

- 🔧 Clean, efficient theme templating with Laravel Blade
- ⚡️ Modern front-end development workflow powered by Vite
- 🎨 Out of the box support for Tailwind CSS
- 🚀 Harness the power of Laravel with [Acorn integration](https://github.com/roots/acorn)
- 📦 Block editor support built-in

Sage brings proper PHP templating and modern JavaScript tooling to WordPress themes. Write organized, component-based code using Laravel Blade, enjoy instant builds and CSS hot-reloading with Vite, and leverage Laravel's robust feature set through Acorn.

[Read the docs to get started](https://roots.io/sage/docs/installation/)

## Support us

Roots is an independent open source org, supported only by developers like you. Your sponsorship funds [WP Packages](https://wp-packages.org/) and the entire Roots ecosystem, and keeps them independent. Support us by purchasing [Radicle](https://roots.io/radicle/) or [sponsoring us on GitHub](https://github.com/sponsors/roots) — sponsors get access to our private Discord.

### Sponsors

<a href="https://carrot.com/"><img src="https://cdn.roots.io/app/uploads/carrot.svg" alt="Carrot" height="90"></a> <a href="https://wordpress.com/"><img src="https://cdn.roots.io/app/uploads/wordpress.svg" alt="WordPress.com" height="90"></a> <a href="https://www.itineris.co.uk/"><img src="https://cdn.roots.io/app/uploads/itineris.svg" alt="Itineris" height="90"></a> <a href="https://kinsta.com/?kaid=OFDHAJIXUDIV"><img src="https://cdn.roots.io/app/uploads/kinsta.svg" alt="Kinsta" height="90"></a> <a href="https://40q.agency/"><img src="https://cdn.roots.io/app/uploads/40q.svg" alt="40Q" height="90"></a>

## Community

Keep track of development and community news.

- Join us on Discord by [sponsoring us on GitHub](https://github.com/sponsors/roots)
- Join us on [Roots Discourse](https://discourse.roots.io/)
- Follow [@rootswp on Twitter](https://twitter.com/rootswp)
- Follow the [Roots Blog](https://roots.io/blog/)
- Subscribe to the [Roots Newsletter](https://roots.io/subscribe/)
