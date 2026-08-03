<?php
/**
 * Plugin Name:       Freer Plugin Hub
 * Plugin URI:        https://jacobfrees.com
 * Description:       The distribution brain for Jacob Frees' free WordPress plugins. Public Plugins page, per-plugin landing pages, ZIP downloads, an email-capture gate, and a private update channel so every installed FreeFlow plugin auto-updates from this site.
 * Version:           1.0.0
 * Author:            Jacob Frees
 * Author URI:        https://jacobfrees.com
 * License:           GPL-2.0-or-later
 * Text Domain:       freeflow-plugin-hub
 * Requires at least: 5.8
 * Requires PHP:      7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FFH_VERSION', '1.0.0' );
define( 'FFH_FILE', __FILE__ );
define( 'FFH_PATH', plugin_dir_path( __FILE__ ) );
define( 'FFH_URL', plugin_dir_url( __FILE__ ) );
define( 'FFH_CPT', 'ffhub_plugin' );

require_once FFH_PATH . 'includes/class-ffh-cpt.php';
require_once FFH_PATH . 'includes/class-ffh-download.php';
require_once FFH_PATH . 'includes/class-ffh-shortcodes.php';
require_once FFH_PATH . 'includes/class-ffh-gate.php';
require_once FFH_PATH . 'includes/class-ffh-admin.php';

function ffh_activate() {
	FFH_CPT::register();
	flush_rewrite_rules();
	if ( false === get_option( 'ffh_settings' ) ) {
		update_option( 'ffh_settings', FFH_Admin::defaults() );
	}
}
register_activation_hook( __FILE__, 'ffh_activate' );

function ffh_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'ffh_deactivate' );

add_action( 'init', 'ffh_init' );
function ffh_init() {
	FFH_CPT::register();
	FFH_Shortcodes::init();
	FFH_Gate::init();
	FFH_Download::init();
}

if ( is_admin() ) {
	add_action( 'admin_menu', array( 'FFH_Admin', 'menu' ) );
	add_action( 'admin_init', array( 'FFH_Admin', 'register_settings' ) );
	add_filter( 'manage_' . FFH_CPT . '_posts_columns', array( 'FFH_Admin', 'columns' ) );
	add_action( 'manage_' . FFH_CPT . '_posts_custom_column', array( 'FFH_Admin', 'column_content' ), 10, 2 );
}

function ffh_uninstall() {
	$posts = get_posts( array( 'post_type' => FFH_CPT, 'numberposts' => -1, 'post_status' => 'any' ) );
	foreach ( $posts as $p ) {
		wp_delete_post( $p->ID, true );
	}
	delete_option( 'ffh_settings' );
	delete_option( 'ffh_emails' );
}
register_uninstall_hook( __FILE__, 'ffh_uninstall' );
