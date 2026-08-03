<?php
/**
 * Optional email-capture gate: exchange an email for the download link.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class FFH_Gate {

	const LOG = 'ffh_emails';

	public static function init() {
		add_action( 'wp_ajax_ffh_get_link', array( __CLASS__, 'get_link' ) );
		add_action( 'wp_ajax_nopriv_ffh_get_link', array( __CLASS__, 'get_link' ) );
	}

	public static function get_link() {
		check_ajax_referer( 'ffh_gate', 'nonce' );

		$slug  = isset( $_POST['slug'] ) ? sanitize_title( wp_unslash( $_POST['slug'] ) ) : '';
		$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		if ( ! is_email( $email ) || ! $slug ) {
			wp_send_json_error( array( 'message' => __( 'Please enter a valid email.', 'freeflow-plugin-hub' ) ) );
		}

		$id = FFH_CPT::by_slug( $slug );
		if ( ! $id ) {
			wp_send_json_error( array( 'message' => __( 'Plugin not found.', 'freeflow-plugin-hub' ) ) );
		}

		// Log the lead (slug-aware, deduped).
		$log = get_option( self::LOG, array() );
		$log[] = array( 'email' => $email, 'slug' => $slug, 'time' => current_time( 'mysql' ) );
		$log = array_slice( array_values( array_filter( $log ) ), -2000 );
		update_option( self::LOG, $log );

		// Optional immediate thank-you with the link (hook for email plugins).
		$dl = FFH_Download::download_url( $slug );
		do_action( 'ffh_download_lead', $email, $slug, $dl );

		wp_send_json_success( array( 'url' => $dl ) );
	}
}
