<?php

/**
 * Plugin Name:       Mini Ajax Cart for WooCommerce
 * Description:        It allows to creation of a beautiful Mini Cart on the WooCommerce site. Adds cart icon to menu bar and bodysx
 * Version:           2.0.10
 * Requires Plugins: woocommerce
 * Text Domain:       mini-cart-for-ajax
 * Domain Path:       /languages
 */


// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

if (! defined('WHMC_PLUGIN_ID')) {
	define( 'WHMC_PLUGIN_ID', 'mini-cart-for-ajax' ); // unique prefix (same plugin ID name for 'lite' and 'pro')
}



/**
 * Currently plugin version.
 * 
 */
define( 'WHMC_LIGHT_VERSION', '2.0.10' );

/**
 * Currently plugin path.
 * 
 */
define( 'WHMC_LIGHT_PATH', plugin_dir_path( __FILE__ ) );



define( 'WHMC_LIGHT_URL', plugin_dir_url( __FILE__ ) );


if (! defined('WHMC_LIGHT_PLUGIN_ID')) {
   define( 'WHMC_LIGHT_PLUGIN_ID', 'whmc_menu' ); // unique prefix (same plugin ID name for 'lite' and 'pro')
}

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require WHMC_LIGHT_PATH . 'inc/class-whmc-light.php';

/**
 * This is used to define regiter activation/deactivation hooks, 
 * version of the plugin.
 */
require WHMC_LIGHT_PATH . 'inc/regiter_hook_light.php';



include_once(ABSPATH.'wp-admin/includes/plugin.php');
if( is_plugin_active('woo_header_mini_cart/woo_header_mini_cart.php') ){
     add_action('update_option_active_plugins', 'whmc_light_deactivate');
}
function whmc_light_deactivate(){
   deactivate_plugins('woo_header_mini_cart/woo_header_mini_cart.php');
}


/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    2.0.10
 */

function whmc_run_light() {

	$plugin = new WHMC_LIGHT_H();
	$plugin->run();

}


whmc_run_light();




