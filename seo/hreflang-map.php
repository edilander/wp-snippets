<?php
/**
 * Print hreflang tags from a map of page paths.
 *
 * Use when: the languages are separate pages and no translation plugin links
 * them. WPML and Polylang print these tags for you.
 * Usage: add one row per page. Each row lists every language, including the
 * page's own, because hreflang only counts when the pages link both ways.
 */

defined( 'ABSPATH' ) || exit;

function snip_hreflang_map() {
	return array(
		array(
			'en'    => '/services/',
			'pt-PT' => '/pt/servicos/',
			'de-CH' => '/de/leistungen/',
		),
	);
}

add_action(
	'wp_head',
	static function () {
		if ( ! is_page() ) {
			return;
		}

		$current = trailingslashit( (string) wp_parse_url( (string) get_permalink(), PHP_URL_PATH ) );

		foreach ( snip_hreflang_map() as $row ) {
			$paths = array_map(
				static function ( $path ) {
					return trailingslashit( (string) wp_parse_url( home_url( $path ), PHP_URL_PATH ) );
				},
				$row
			);
			if ( ! in_array( $current, $paths, true ) ) {
				continue;
			}
			foreach ( $row as $lang => $path ) {
				printf( '<link rel="alternate" hreflang="%s" href="%s">' . "\n", esc_attr( $lang ), esc_url( home_url( $path ) ) );
			}
			// The first language in the row is the fallback.
			printf( '<link rel="alternate" hreflang="x-default" href="%s">' . "\n", esc_url( home_url( reset( $row ) ) ) );
			return;
		}
	}
);
