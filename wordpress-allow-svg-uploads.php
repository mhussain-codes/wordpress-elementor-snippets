<?php
/**
 * Snippet Name: Allow SVG Uploads
 * Description: Enables SVG image uploads in the WordPress Media Library.
 * How to use: Copy and paste this into your functions.php file.
 */

add_filter( 'upload_mimes', 'mhussain_allow_svg_uploads' );

function mhussain_allow_svg_uploads( $mimes ) {
    // Add SVG to the list of allowed file types
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}

// Optional: Fix the display of SVGs in the WordPress admin grid view
add_action( 'admin_head', 'mhussain_fix_svg_display' );

function mhussain_fix_svg_display() {
    echo '<style type="text/css">
          .attachment-266x266, .thumbnail img { 
               width: 100% !important; 
               height: auto !important; 
          }
          </style>';
}
