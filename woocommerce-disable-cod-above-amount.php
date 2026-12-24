<?php
/**
 * Disable Cash on Delivery above a cart total in WooCommerce.
 *
 * High-value COD parcels are refused at the door more often, and the seller
 * pays courier charges both ways. This snippet hides the COD gateway when
 * the cart total passes a limit, so large orders go through prepaid methods.
 *
 * Usage: paste into your child theme functions.php or a code snippets plugin.
 * Change the limit below to your store currency amount.
 */

add_filter( 'woocommerce_available_payment_gateways', function ( $gateways ) {
	$cod_limit = 10000; // Hide COD when cart total is above this amount.

	if ( is_admin() || ! function_exists( 'WC' ) || ! WC()->cart ) {
		return $gateways;
	}

	if ( WC()->cart->get_total( 'edit' ) > $cod_limit && isset( $gateways['cod'] ) ) {
		unset( $gateways['cod'] );
	}

	return $gateways;
} );
