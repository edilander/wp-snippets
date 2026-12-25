<?php
/**
 * Keep search results and author, date and tag archives out of the index.
 *
 * Use when: a small site has archives that repeat the same few posts.
 * Needs: WordPress 5.7+. SEO plugins have their own setting for this and may
 * replace the core robots tag, so use one or the other.
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'wp_robots',
	static function ( $robots ) {
		if ( is_search() || is_author() || is_date() || is_tag() ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);
