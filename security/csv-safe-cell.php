<?php
/**
 * Make a value safe to export to CSV.
 *
 * Excel and Google Sheets run a cell as a formula when it starts with = + - @.
 * Someone can type a formula into a form and have it run on the computer of
 * whoever opens the export.
 *
 * Usage: fputcsv( $handle, array_map( 'snip_csv_safe_cell', $row ), ',', '"', '' );
 */

defined( 'ABSPATH' ) || exit;

function snip_csv_safe_cell( $value ) {
	// Real numbers, including negative ones, are safe.
	if ( is_int( $value ) || is_float( $value ) ) {
		return $value;
	}

	$value = (string) $value;

	return preg_match( '/^\s*[=+\-@]|^[\t\r]/', $value ) ? "'" . $value : $value;
}
