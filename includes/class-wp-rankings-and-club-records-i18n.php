<?php

/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @link       https://markfallaize.com
 * @since      1.0.0
 *
 * @package    Wp_Rankings_And_Club_Records
 * @subpackage Wp_Rankings_And_Club_Records/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    Wp_Rankings_And_Club_Records
 * @subpackage Wp_Rankings_And_Club_Records/includes
 * @author     Mark Fallaize <markfallaize14@gmail.com>
 */
class Wp_Rankings_And_Club_Records_i18n {


	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'wp-rankings-and-club-records',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);

	}



}
