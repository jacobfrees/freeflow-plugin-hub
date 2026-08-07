<?php
/**
 * Plugin Name:       Freer Plugin Hub
 * Plugin URI:        https://jacobfrees.com
 * Description:       The distribution brain for Jacob Frees' free WordPress plugins. Public Plugins page, per-plugin landing pages, ZIP downloads, an email-capture gate, and a private update channel so every installed Freer plugin auto-updates from this site.
 * Version:           1.0.0
 * Author:            Jacob Frees
 * Author URI:        https://jacobfrees.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       freer-plugin-hub
 * Requires at least: 5.8
 * Requires PHP:      7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FREER_PLUGIN_HUB_VERSION', '1.0.0' );
define( 'FREER_PLUGIN_HUB_FILE', __FILE__ );
define( 'FREER_PLUGIN_HUB_PATH', plugin_dir_path( __FILE__ ) );
define( 'FREER_PLUGIN_HUB_URL', plugin_dir_url( __FILE__ ) );
define( 'FREER_PLUGIN', 'freer_plugin' );

require_once FREER_PLUGIN_HUB_PATH . 'includes/class-freer-hub-cpt.php';
require_once FREER_PLUGIN_HUB_PATH . 'includes/class-freer-hub-download.php';
require_once FREER_PLUGIN_HUB_PATH . 'includes/class-freer-hub-shortcodes.php';
require_once FREER_PLUGIN_HUB_PATH . 'includes/class-freer-hub-gate.php';
require_once FREER_PLUGIN_HUB_PATH . 'includes/class-freer-hub-admin.php';

function freer_hub_activate() {
	Freer_Hub_CPT::register();
	flush_rewrite_rules();
	if ( false === get_option( 'freer_hub_settings' ) ) {
		update_option( 'freer_hub_settings', Freer_Hub_Admin::defaults() );
	}
}
register_activation_hook( __FILE__, 'freer_hub_activate' );

function freer_hub_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'freer_hub_deactivate' );

add_action( 'init', 'freer_hub_init' );
function freer_hub_init() {
	Freer_Hub_CPT::register();
	Freer_Hub_Shortcodes::init();
	Freer_Hub_Gate::init();
	Freer_Hub_Download::init();
}

if ( is_admin() ) {
	add_action( 'admin_menu', array( 'Freer_Hub_Admin', 'menu' ) );
	add_action( 'admin_init', array( 'Freer_Hub_Admin', 'register_settings' ) );
	add_filter( 'manage_' . FREER_PLUGIN . '_posts_columns', array( 'Freer_Hub_Admin', 'columns' ) );
	add_action( 'manage_' . FREER_PLUGIN . '_posts_custom_column', array( 'Freer_Hub_Admin', 'column_content' ), 10, 2 );
}

function freer_hub_uninstall() {
	$posts = get_posts( array( 'post_type' => FREER_PLUGIN, 'numberposts' => -1, 'post_status' => 'any' ) );
	foreach ( $posts as $p ) {
		wp_delete_post( $p->ID, true );
	}
	delete_option( 'freer_hub_settings' );
	delete_option( 'freer_hub_emails' );
}
register_uninstall_hook( __FILE__, 'freer_hub_uninstall' );
