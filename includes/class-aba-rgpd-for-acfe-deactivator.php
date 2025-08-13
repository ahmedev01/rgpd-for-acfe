<?php

/**
 * Fired during plugin deactivation
 *
 * @link       http://ahmedev.com
 * @since      1.0.0
 *
 * @package    rgpd-for-acfe
 * @subpackage rgpd-for-acfe/includes
 */

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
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
if ( ! class_exists( 'ABA_Rgpd_For_Acfe_Deactivator' ) ) {
class ABA_Rgpd_For_Acfe_Deactivator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate() {
        unregister_post_type( 'entite' );
        flush_rewrite_rules();
	}

}
}