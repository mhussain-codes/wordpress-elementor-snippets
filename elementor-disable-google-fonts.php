<?php
/**
 * Snippet Name: Disable Elementor Google Fonts
 * Description: Prevents Elementor from automatically loading Google Fonts to improve page speed and GDPR compliance.
 * How to use: Copy and paste this into your functions.php file.
 */

add_filter( 'elementor/frontend/print_google_fonts', '__return_false' );
