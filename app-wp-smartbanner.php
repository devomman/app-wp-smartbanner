<?php
/**
 * Plugin Name: App WP Smart Banner
 * Plugin URI: https://github.com/devomman/app-wp-smartbanner
 * Description: Customisable App Smart banner for iOS, Android, and Huawei AppGallery. Supports RTL, WPML, custom colors, and WooCommerce HPOS.
 * Version: 2.3
 * Author: Muhammad Omman (@devomman)
 * Author URI: https://github.com/devomman
 * Text Domain: app-wp-smartbanner
 * Domain Path: /languages
 * Requires at least: 6.4
 * Tested up to: 6.8
 * Requires PHP: 7.4
 * WC requires at least: 8.0
 * WC tested up to: 9.8
 *
 * @package App_WP_Smartbanner
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Declare WooCommerce HPOS (High Performance Order Storage / Custom Order Tables) compatibility.
 * This plugin does not use order data, so it is fully compatible.
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

// Require the main class from this plugin directory, not the process working directory.
require_once __DIR__ . '/class-app-wp-smartbanner.php';

/**
 * App_WP_Smartbanner
 *
 * The main function responsible for returning the one true acf Instance to functions everywhere.
 * Use this function like you would a global variable, except without needing to declare the global.
 *
 * Example: <?php $app_wp_smartbanner = app_wp_smartbanner(); ?>
 *
 * @date    08/12/2023
 * @since   1.0
 *
 * @return  App_WP_Smartbanner
 */
function app_wp_smartbanner() {
	global $app_wp_smartbanner;

	// Instantiate only once.
	if ( ! isset( $app_wp_smartbanner ) ) {
		$app_wp_smartbanner = new App_WP_Smartbanner();
		$app_wp_smartbanner->initialize();
	}
	return $app_wp_smartbanner;
}

// Instantiate.
app_wp_smartbanner();
