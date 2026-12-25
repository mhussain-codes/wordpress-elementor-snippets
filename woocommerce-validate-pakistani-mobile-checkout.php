<?php
/**
 * Validate the billing phone as a Pakistani mobile number at WooCommerce checkout.
 *
 * Cash on delivery stores lose money on fake or incomplete phone numbers:
 * the courier cannot call the customer, the parcel comes back, and the
 * seller pays return charges. This snippet stops the order at checkout
 * unless the phone looks like a real Pakistani mobile number.
 *
 * Accepted formats: 03001234567, 0300 1234567, 0300-1234567,
 * +923001234567, 923001234567, 00923001234567.
 *
 * Paste into your child theme functions.php or a code snippets plugin.
 * Test on staging first.
 */

add_action( 'woocommerce_checkout_process', function () {
	if ( empty( $_POST['billing_phone'] ) ) {
		return; // WooCommerce already reports a missing required phone.
	}

	$phone = sanitize_text_field( wp_unslash( $_POST['billing_phone'] ) );
	$digits = preg_replace( '/\D+/', '', $phone );

	// Normalise international prefixes to the local 0xxxxxxxxxx form.
	if ( strpos( $digits, '0092' ) === 0 ) {
		$digits = '0' . substr( $digits, 4 );
	} elseif ( strpos( $digits, '92' ) === 0 && strlen( $digits ) === 12 ) {
		$digits = '0' . substr( $digits, 2 );
	}

	// Pakistani mobile numbers are 11 digits and start with 03.
	if ( ! preg_match( '/^03\d{9}$/', $digits ) ) {
		wc_add_notice(
			__( 'Please enter a valid Pakistani mobile number, for example 0300 1234567. We call this number to confirm your order.', 'your-text-domain' ),
			'error'
		);
	}
} );
