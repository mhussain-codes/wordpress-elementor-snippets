<?php
/**
 * Snippet Name: Change "Add to Cart" Text
 * Description: Changes the default "Add to Cart" button text on single product pages.
 * How to use: Copy and paste this into your functions.php file.
 */

add_filter( 'woocommerce_product_single_add_to_cart_text', 'mhussain_custom_cart_button_text' );

function mhussain_custom_cart_button_text() {
    // Change 'Buy Now' to whatever text you want the button to say
    return __( 'Buy Now', 'woocommerce' ); 
}
