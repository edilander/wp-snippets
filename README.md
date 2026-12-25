# WP Snippets

Short WordPress, WooCommerce, Elementor and SEO snippets, one per file. Each file starts with a comment that says when to use it and what it needs.

## Use a snippet

Read the comment at the top, then copy the file to `wp-content/mu-plugins/`. WordPress loads it without activation. You can also paste the code, without the opening `<?php`, into a snippets plugin.

Test on a staging copy first. Functions and constants use the `snip_` prefix, so change it if another plugin uses the same one.

## Security

| Snippet | What it does |
|---|---|
| [disable-xmlrpc.php](security/disable-xmlrpc.php) | Turns off XML-RPC logins and pingbacks |
| [block-user-enumeration.php](security/block-user-enumeration.php) | Hides usernames from visitors in the REST API, author URLs and sitemap |
| [contact-form-handler.php](security/contact-form-handler.php) | Contact form with a nonce, a honeypot and an hourly limit |
| [csv-safe-cell.php](security/csv-safe-cell.php) | Stops form entries from running as formulas in a CSV export |

## SEO

| Snippet | What it does |
|---|---|
| [local-business-schema.php](seo/local-business-schema.php) | Prints LocalBusiness structured data on the front page |
| [hreflang-map.php](seo/hreflang-map.php) | Prints `hreflang` tags from a map of page paths |
| [noindex-thin-archives.php](seo/noindex-thin-archives.php) | Keeps search results and thin archives out of the index |

## Performance

| Snippet | What it does |
|---|---|
| [preload-hero-image.php](performance/preload-hero-image.php) | Preloads the featured image |
| [disable-emoji-script.php](performance/disable-emoji-script.php) | Removes the WordPress emoji script and styles |

## WooCommerce

| Snippet | What it does |
|---|---|
| [hide-paid-shipping-when-free.php](woocommerce/hide-paid-shipping-when-free.php) | Hides paid shipping when free shipping is available |
| [minimum-order.php](woocommerce/minimum-order.php) | Requires a minimum order value |

## Elementor

| Snippet | What it does |
|---|---|
| [disable-google-fonts.php](elementor/disable-google-fonts.php) | Stops Elementor from loading Google Fonts |
| [html-widget-section.html](elementor/html-widget-section.html) | Self-contained section for the HTML widget, with scoped CSS |

## Licence

[MIT](LICENSE). Made by [Edilander Tôrres](https://edilandertorres.com), WordPress developer in Braga, Portugal.
