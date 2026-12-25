<?php
/**
 * Turn off XML-RPC logins and pingbacks.
 *
 * Use when: nobody publishes through XML-RPC. Jetpack and some older mobile
 * apps need it, so check first.
 * Needs: WordPress 4.4+
 */

defined( 'ABSPATH' ) || exit;

// Methods that need a login.
add_filter( 'xmlrpc_enabled', '__return_false' );

// Pingbacks do not need a login, so the filter above leaves them on.
add_filter(
	'xmlrpc_methods',
	static function ( $methods ) {
		unset( $methods['pingback.ping'], $methods['pingback.extensions.getPingbacks'] );
		return $methods;
	}
);

add_filter(
	'wp_headers',
	static function ( $headers ) {
		unset( $headers['X-Pingback'] );
		return $headers;
	}
);
