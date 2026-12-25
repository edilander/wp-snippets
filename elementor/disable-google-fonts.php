<?php
/**
 * Stop Elementor from loading fonts from Google's servers.
 *
 * Use when: you host the fonts yourself, for privacy or speed. Add your own
 * @font-face rules first, or the text falls back to a system font.
 * Needs: Elementor. This does not change fonts that a theme or another plugin loads.
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'elementor/frontend/print_google_fonts', '__return_false' );
