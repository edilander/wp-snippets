<?php
/**
 * Print LocalBusiness structured data on the front page.
 *
 * Use when: a business has a physical address and your SEO plugin does not
 * print this already. Two copies with different data are worse than none.
 * Usage: replace the example values. Use the same name, address and phone as
 * the Google Business Profile.
 * Test: https://search.google.com/test/rich-results
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_head',
	static function () {
		if ( ! is_front_page() ) {
			return;
		}

		$data = array(
			'@context'                  => 'https://schema.org',
			'@type'                     => 'LocalBusiness', // Pick a closer type if one fits, such as BeautySalon.
			'@id'                       => home_url( '/#business' ),
			'name'                      => 'Example Business',
			'url'                       => home_url( '/' ),
			'telephone'                 => '+351 000 000 000',
			'image'                     => home_url( '/wp-content/uploads/front.jpg' ),
			'address'                   => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => '1 Example Street',
				'postalCode'      => '0000-000',
				'addressLocality' => 'Braga',
				'addressCountry'  => 'PT',
			),
			'openingHoursSpecification' => array(
				array(
					'@type'     => 'OpeningHoursSpecification',
					'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ),
					'opens'     => '09:00',
					'closes'    => '18:00',
				),
			),
		);

		// JSON_HEX_TAG keeps a "</script>" inside a value from closing the tag.
		printf(
			'<script type="application/ld+json">%s</script>' . "\n",
			wp_json_encode( $data, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) // phpcs:ignore WordPress.Security.EscapeOutput
		);
	}
);
