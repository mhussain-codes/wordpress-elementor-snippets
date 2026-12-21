<?php
/**
 * Hide the WordPress admin bar for non-admin users.
 *
 * Useful on membership, WooCommerce and client sites where subscribers
 * and customers should never see the black admin toolbar on the front end.
 * Admins (anyone who can edit posts) keep the toolbar.
 *
 * Paste into your child theme's functions.php or a code-snippets plugin.
 * Do not paste the opening <?php tag if your file already has one.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_filter( 'show_admin_bar', 'hws_hide_admin_bar_for_non_admins' );

function hws_hide_admin_bar_for_non_admins( $show ) {
    if ( ! current_user_can( 'edit_posts' ) ) {
        return false;
    }

    return $show;
}
