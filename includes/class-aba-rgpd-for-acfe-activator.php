<?php

/**
 * Fired during plugin activation
 *
 * @link       http://ahmedev.com
 * @since      1.0.0
 *
 * @package    rgpd-for-acfe
 * @subpackage rgpd-for-acfe/publicincludes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    rgpd-for-acfe
 * @subpackage rgpd-for-acfe/includes
 * @author     Ahmed Benali <me@ahmedev.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}
if ( ! class_exists( 'ABA_Rgpd_For_Acfe_Activator' ) ) {
class ABA_Rgpd_For_Acfe_Activator {
    
	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
            flush_rewrite_rules();

	}
}
}