<?php
/**
 * Snippet Name: Hide Out of Stock Products
 * Description: Removes out-of-stock items from the WooCommerce shop and category pages.
 * How to use: Copy and paste this into your functions.php file or a code snippets plugin.
 */

// Step 1: Tell WooCommerce to run our custom function before it loads products
add_action( 'woocommerce_product_query', 'mhussain_hide_out_of_stock' );

function mhussain_hide_out_of_stock( $query ) {
    
    // Step 2: Make sure we don't accidentally hide them in the WordPress Admin dashboard!
    if ( is_admin() ) {
        return; // Stop the code here if we are in the backend
    }

    // Step 3: Get the current list of rules WooCommerce is using to find products
    $current_rules = $query->get( 'meta_query' );

    // If there are no rules yet, create an empty list
    if ( empty( $current_rules ) ) {
        $current_rules = array();
    }

    // Step 4: Add our new rule -> "Stock status must NOT be outofstock"
    $current_rules[] = array(
        'key'     => '_stock_status',
        'value'   => 'outofstock',
        'compare' => '!=' 
    );

    // Step 5: Apply our updated rules back to WooCommerce
    $query->set( 'meta_query', $current_rules );
}
