<?php
/**
 * Optional email-capture gate: exchange an email for the download link.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Freer_Hub_Gate {

	const LOG = 'freer_hub_emails';

	public static function init() {
		add_action( 'wp_ajax_freer_hub_get_link', array( __CLASS__, 'get_link' ) );
		add_action( 'wp_ajax_nopriv_freer_hub_get_link', array( __CLASS__, 'get_link' ) );
	}

	public static function get_link() {
		check_ajax_referer( 'freer_hub_gate', 'nonce' );

		$slug  = isset( $_POST['slug'] ) ? sanitize_title( wp_unslash( $_POST['slug'] ) ) : '';
		$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		if ( ! is_email( $email ) || ! $slug ) {
			wp_send_json_error( array( 'message' => __( 'Please enter a valid email.', 'freer-plugin-hub' ) ) );
		}

		$id = Freer_Hub_CPT::by_slug( $slug );
		if ( ! $id ) {
			wp_send_json_error( array( 'message' => __( 'Plugin not found.', 'freer-plugin-hub' ) ) );
		}

		// Log the lead (slug-aware, deduped).
		$log = get_option( self::LOG, array() );
		$log[] = array( 'email' => $email, 'slug' => $slug, 'time' => current_time( 'mysql' ) );
		$log = array_slice( array_values( array_filter( $log ) ), -2000 );
		update_option( self::LOG, $log );

		// Optional immediate thank-you with the link (hook for email plugins).
		$dl = Freer_Hub_Download::download_url( $slug );
		do_action( 'freer_hub_download_lead', $email, $slug, $dl );

		wp_send_json_success( array( 'url' => $dl ) );
	}
}
