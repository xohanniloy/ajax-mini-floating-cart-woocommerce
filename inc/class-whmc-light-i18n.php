<?php

/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      2.0.10
 *
 * @package    mini-cart-for-ajax
 * @subpackage mini-cart-for-ajax/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      2.0.10
 * @package    mini-cart-for-ajax
 * @subpackage mini-cart-for-ajax/includes
 */
class WHMC_i18n_light {


	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    2.0.10
	 */
	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'mini-cart-for-ajax',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);

	}



}
