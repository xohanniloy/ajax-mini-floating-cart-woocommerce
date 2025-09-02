<?php

/**
 * Fired during plugin activation
 * @since      2.0.10
 *
 * @package    mini-cart-for-ajax
 * @subpackage mini-cart-for-ajax/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      2.0.10
 * @package    mini-cart-for-ajax
 * @subpackage mini-cart-for-ajax/includes

 */
class Mcfwc_Activator_Light {


	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    2.0.10
	 */
	public static function activate() {
      $nonce = wp_create_nonce( 'whmc-nonce' );
      if ( ! wp_verify_nonce( $nonce, 'whmc-nonce' ) ) return;
		flush_rewrite_rules();
		
		add_option('whmc_option' , '');


		update_option('whmc_option' , sanitize_text_field(wp_unslash($_POST['whmc_option'])));

	}

}
