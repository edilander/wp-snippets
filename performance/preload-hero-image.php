<?php
/**
 * Preload the featured image on single pages and posts.
 *
 * Use when: the featured image is the largest element on screen and the
 * browser finds it late, for example because it is a CSS background.
 * Skip it when the image is a normal <img> near the top of the HTML.
 * Usage: set the size to the one your template prints. A different size makes
 * the browser download two images.
 * Needs: WordPress 6.1+
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'wp_preload_resources',
	static function ( $resources ) {
		if ( ! is_singular() || ! has_post_thumbnail() ) {
			return $resources;
		}

		$size  = 'full';
		$id    = get_post_thumbnail_id();
		$image = wp_get_attachment_image_url( $id, $size );
		if ( ! $image ) {
			return $resources;
		}

		$resources[] = array(
			'href'          => $image,
			'as'            => 'image',
			'fetchpriority' => 'high',
		);

		return $resources;
	}
);
