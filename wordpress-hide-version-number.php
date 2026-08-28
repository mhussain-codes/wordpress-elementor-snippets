<?php
/**
 * Snippet Name: Hide WordPress Version
 * Description: Removes the WordPress version number from the site's source code to improve security.
 * How to use: Copy and paste this into your functions.php file.
 */

add_filter( 'the_generator', '__return_false' );
