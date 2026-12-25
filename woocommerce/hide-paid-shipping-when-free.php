<?php
/**
 * Show only free shipping and local pickup when free shipping is available.
 *
 * Use when: customers who qualify for free shipping still see paid options.
 * After you add it, save a shipping zone once to clear the cached rates.
 * Needs: WooCommerce 3.0+
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'woocommerce_package_rates',
	static function ( $rates ) {
		$has_free = false;
		$keep     = array();

		foreach ( $rates as $id => $rate ) {
			if ( 'free_shipping' === $rate->get_method_id() ) {
				$has_free = true;
			}
			// "pickup_location" is the pickup method of the block checkout.
			if ( in_array( $rate->get_method_id(), array( 'free_shipping', 'local_pickup', 'pickup_location' ), true ) ) {
				$keep[ $id ] = $rate;
			}
		}

		return $has_free ? $keep : $rates;
	},
	100
);
