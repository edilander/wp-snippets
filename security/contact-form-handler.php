<?php
/**
 * A contact form with a nonce, a honeypot and an hourly limit.
 *
 * Use when: a site needs one simple form and a form plugin would be too much.
 * Usage: put [snip_contact] in a page. Messages go to the site admin's email.
 * Needs: WordPress 5.0+. Exclude the page from full-page cache, because a
 * cached nonce expires.
 */

defined( 'ABSPATH' ) || exit;

add_shortcode(
	'snip_contact',
	static function () {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only, matched against a closed list.
		$raw      = $_GET['snip_contact'] ?? '';
		$state    = is_string( $raw ) ? sanitize_key( $raw ) : '';
		$messages = array(
			'sent'  => 'Thank you. Your message was sent.',
			'error' => 'Your message was not sent. Check the fields and try again.',
			'limit' => 'Too many messages. Try again in an hour.',
		);

		ob_start();
		if ( isset( $messages[ $state ] ) ) {
			printf( '<p role="status">%s</p>', esc_html( $messages[ $state ] ) );
		}
		?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="snip_contact">
			<?php wp_nonce_field( 'snip_contact' ); ?>
			<p><label>Name<br><input name="snip_name" autocomplete="name" maxlength="100" required></label></p>
			<p><label>Email<br><input type="email" name="snip_email" autocomplete="email" maxlength="200" required></label></p>
			<p><label>Message<br><textarea name="snip_message" rows="6" maxlength="5000" required></textarea></label></p>
			<p style="position:absolute;left:-9999px" aria-hidden="true"><label>Leave this empty<input name="snip_website" tabindex="-1" autocomplete="off"></label></p>
			<p><button type="submit">Send message</button></p>
		</form>
		<?php
		return ob_get_clean();
	}
);

function snip_contact_handle() {
	check_admin_referer( 'snip_contact' );

	$finish = static function ( $state ) {
		$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
		wp_safe_redirect( add_query_arg( 'snip_contact', $state, $back ) );
		exit;
	};
	$field  = static function ( $key ) {
		// phpcs:ignore WordPress.Security -- The nonce is checked above and callers sanitize.
		return isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
	};

	// A bot filled in the hidden field. Report success so it does not retry.
	if ( '' !== $field( 'snip_website' ) ) {
		$finish( 'sent' );
	}

	// Behind a proxy or CDN, REMOTE_ADDR may be the proxy's address.
	$key   = 'snip_contact_' . wp_hash( sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) ) );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		$finish( 'limit' );
	}
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	$name    = mb_substr( sanitize_text_field( $field( 'snip_name' ) ), 0, 100 );
	$email   = sanitize_email( $field( 'snip_email' ) );
	$message = mb_substr( sanitize_textarea_field( $field( 'snip_message' ) ), 0, 5000 );

	if ( '' === $name || '' === $message || ! is_email( $email ) ) {
		$finish( 'error' );
	}

	$sent = wp_mail(
		get_option( 'admin_email' ),
		sprintf( 'Website message from %s', $name ),
		$message . "\n\n" . $name . "\n" . $email,
		array( 'Reply-To: ' . $email )
	);

	$finish( $sent ? 'sent' : 'error' );
}
add_action( 'admin_post_snip_contact', 'snip_contact_handle' );
add_action( 'admin_post_nopriv_snip_contact', 'snip_contact_handle' );
