<?php
/**
 * Remove plugin options on uninstall.
 *
 * @package App_WP_Smartbanner
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'app_wp_smartbanner_options_fields' );
