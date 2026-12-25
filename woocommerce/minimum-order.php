<?php
/**
 * Require a minimum order value before checkout.
 *
 * Use when: small orders cost more to ship than they earn.
 * Usage: change the amount below. It compares against the cart subtotal
 * before discounts and shipping, with or without tax to match your settings.
 * Needs: WooCommerce 3.0+
 */

defined( 'ABSPATH' ) || exit;

const SNIP_MINIMUM_ORDER = 25;

// Runs on the cart, the classic checkout and the block checkout.
add_action(
	'woocommerce_check_cart_items',
	static function () {
		if ( ! WC()->cart || WC()->cart->is_empty() ) {
			return;
		}

		$subtotal = (float) WC()->cart->get_displayed_subtotal();

		if ( $subtotal < SNIP_MINIMUM_ORDER ) {
			wc_add_notice(
				sprintf(
					'The minimum order is %1$s. Your cart has %2$s.',
					wp_strip_all_tags( wc_price( SNIP_MINIMUM_ORDER ) ),
					wp_strip_all_tags( wc_price( $subtotal ) )
				),
				'error'
			);
		}
	}
);
