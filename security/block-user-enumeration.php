<?php
/**
 * Stop visitors from listing usernames through the REST API and ?author=1.
 *
 * Use when: the site has no public author pages.
 * Needs: WordPress 4.7+
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'rest_endpoints',
	static function ( $endpoints ) {
		if ( is_user_logged_in() ) {
			return $endpoints;
		}
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		return $endpoints;
	}
);

// Priority 1 runs before redirect_canonical(), which would reveal the username.
add_action(
	'template_redirect',
	static function () {
		if ( is_author() && ! is_user_logged_in() ) {
			wp_safe_redirect( home_url( '/' ), 302 );
			exit;
		}
	},
	1
);

// The core sitemap lists authors too.
add_filter(
	'wp_sitemaps_add_provider',
	static function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);
