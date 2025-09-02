<?php

/**
 * Fired during plugin deactivation
 * @since      2.0.10
 *
 * @package    mini-cart-for-ajax
 * @subpackage mini-cart-for-ajax/includes
 */

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      2.0.10
 * @package    mini-cart-for-ajax
 * @subpackage mini-cart-for-ajax/includes
 */
class Mcfwc_Deactivator_Light {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    2.0.10
	 */
	public static function deactivate() {

		flush_rewrite_rules();

	}

}
