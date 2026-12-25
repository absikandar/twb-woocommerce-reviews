<?php
/* 
Plugin Name: 		TWB Woocommerce Reviews
Plugin URI: 		https://wppatch.com/plugins/
Description: 		This plugin lets you add WooCommerce product reviews on a page/post using shortcode. You can specify reviews per product basis, exclude specific reviews, limit the number of reviews displayed and more. There are three layouts. Slider and List and Masonry. The plugin is responsive and easily customizable.
Author: 			wpPatch
Author URI: 		https://wppatch.com/
Version: 			2.0.0
Requires at least: 	6.5
Requires PHP: 		7.4
Requires Plugins: 	woocommerce
WC requires at least: 7.1
WC tested up to: 	11.4
License:           	GPL v2 or later
License URI:      	https://www.gnu.org/licenses/gpl-2.0.html
Text Domain:       	twb-woocommerce-reviews

Copyright 2026 TWB Woocommerce Reviews

This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License, version 2, as
published by the Free Software Foundation.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

==============================================================*/

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

//Define Directory Separator
if (!defined('DS')) { define('DS','/'); }

//Define plugin path
define('TWB_WC_REVIEWS_DIR', plugin_dir_path( __FILE__ ));
define('TWB_WC_REVIEWS_URL', plugin_dir_url( __FILE__ ));
define('TWB_WC_REVIEWS_VERSION', '2.0.0');

// Declare WooCommerce feature compatibility. The plugin only reads product reviews:
// it never touches orders (HPOS) or the cart / checkout (blocks).
add_action( 'before_woocommerce_init', function () {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
	}
} );

// Check if woocommerce is installed
add_action('admin_notices', 'twb_wcr_admin_notice');
function twb_wcr_admin_notice() {
	//if (! in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {
	if ( ! class_exists( 'WooCommerce' ) ) {
		$class = 'notice notice-error';
		$message = __( 'TWB Woocommerce Reviews plugin requires WooCommerce plugin to be installed and activated.', 'twb-woocommerce-reviews' );
		printf( '<div class="%1$s"><p>%2$s</p></div>', esc_attr( $class ), esc_html( $message ) );
	}
}

//register admin script
add_action( 'admin_enqueue_scripts', 'twb_wc_reviews_admin_scripts' );
function twb_wc_reviews_admin_scripts( $hook_suffix ) {

	if ( 'settings_page_twb-woocommerce-reviews' !== $hook_suffix )
	return;
	
    //enqueue iris colorpicker
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_style( 'twb_wcr_admin_css', TWB_WC_REVIEWS_URL . 'admin/css/twb_wcr_admin.css', array(), TWB_WC_REVIEWS_VERSION );
	wp_enqueue_script( 'twb_wcr_admin_js', TWB_WC_REVIEWS_URL . 'admin/js/admin_js.js', array('jquery', 'wp-color-picker'), TWB_WC_REVIEWS_VERSION, true);
}

// Register frontend assets. They only load on pages that show the shortcode (see twb_wcr_enqueue_assets()).
add_action('wp_enqueue_scripts', 'twb_wc_reviews_scripts');
function twb_wc_reviews_scripts() {
	twb_wcr_register_assets();

	// Shortcode in the page content: load now so the styles print in <head>.
	// Elsewhere (widgets, templates, page builders) the shortcode loads them when it renders.
	if ( is_singular() ) {
		$post = get_post();
		if ( $post && has_shortcode( $post->post_content, 'twb_wc_reviews' ) ) {
			twb_wcr_enqueue_assets();
		}
	}
}
//include files
require TWB_WC_REVIEWS_DIR . 'admin/options.php';
require TWB_WC_REVIEWS_DIR . 'twb-output.php';
require_once TWB_WC_REVIEWS_DIR . 'twb_wc_reviews_functions.php';