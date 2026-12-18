<?php
/**
 * Remove plugin options on uninstall.
 *
 * @package App_WP_Smartbanner
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Delete this plugin's options for the current site.
 *
 * @return void
 */
function app_wp_smartbanner_delete_options() {
	delete_option( 'app_wp_smartbanner_options_fields' );
}

if ( is_multisite() ) {
	$site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);

	foreach ( $site_ids as $site_id ) {
		switch_to_blog( (int) $site_id );
		app_wp_smartbanner_delete_options();
		restore_current_blog();
	}
} else {
	app_wp_smartbanner_delete_options();
}
