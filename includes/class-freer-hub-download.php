<?php
/**
 * ZIP download + WordPress plugin-update channel, exposed as REST routes.
 *
 * Using REST (not front-end query vars) keeps both endpoints dynamic and
 * cache-proof behind LiteSpeed/object caches: WP never serves a cached page
 * for /wp-json/freer_hub/v1/*.
 *
 *   UPDATE  GET /wp-json/freer_hub/v1/update/<slug>   -> standard WP update JSON
 *   DOWNLOAD GET /wp-json/freer_hub/v1/download/<slug>?t=<token> -> 302 to the ZIP attachment
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Freer_Hub_Download {

	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'rest_routes' ) );
	}

	public static function rest_routes() {
		register_rest_route( 'freer_hub/v1', '/update/(?P<slug>[a-z0-9\-]+)', array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => array( __CLASS__, 'rest_update' ),
			'permission_callback' => '__return_true',
		) );
		register_rest_route( 'freer_hub/v1', '/download/(?P<slug>[a-z0-9\-]+)', array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => array( __CLASS__, 'rest_download' ),
			'permission_callback' => '__return_true',
		) );
	}

	/** Signed token so only links we generate can redirect to a ZIP. */
	public static function token( $slug ) {
		return md5( wp_salt( 'auth' ) . ':freer_hub:' . sanitize_title( $slug ) );
	}

	public static function download_url( $slug ) {
		$slug = sanitize_title( $slug );
		return add_query_arg( array( 't' => self::token( $slug ) ), home_url( '/wp-json/freer_hub/v1/download/' . $slug . '/' ) );
	}

	public static function update_url( $slug ) {
		return home_url( '/wp-json/freer_hub/v1/update/' . sanitize_title( $slug ) . '/' );
	}

	/** Standard WordPress plugin-update JSON for one slug. */
	public static function rest_update( $request ) {
		$id = Freer_Hub_CPT::by_slug( $request['slug'] );
		if ( ! $id ) {
			return new WP_Error( 'freer_hub_not_found', __( 'Plugin not found.', 'freer-plugin-hub' ), array( 'status' => 404 ) );
		}

		$p        = Freer_Hub_CPT::get( $id );
		$file_url = $p['attachment'] ? wp_get_attachment_url( $p['attachment'] ) : self::download_url( $p['slug'] );

		return rest_ensure_response( array(
			'slug'        => $p['slug'],
			'version'     => $p['version'],
			'new_version' => $p['version'],
			'package'     => $file_url,
			'requires'    => $p['requires'],
			'tested'      => $p['tested'],
			'url'         => home_url( '/' ),
		) );
	}

	/** Verify the signed token, bump the counter, redirect to the static ZIP file. */
	public static function rest_download( $request ) {
		$slug = $request['slug'];
		$tok  = isset( $request['t'] ) ? $request['t'] : '';
		$id   = Freer_Hub_CPT::by_slug( $slug );

		if ( ! $id || ! hash_equals( self::token( $slug ), $tok ) ) {
			return new WP_Error( 'freer_hub_forbidden', __( 'Invalid download link.', 'freer-plugin-hub' ), array( 'status' => 403 ) );
		}

		update_post_meta( $id, 'freer_plugin_download_count', ( (int) get_post_meta( $id, 'freer_plugin_download_count', true ) ) + 1 );

		$att = (int) get_post_meta( $id, 'freer_plugin_zip_attachment_id', true );
		$url = $att ? wp_get_attachment_url( $att ) : '';
		if ( ! $url ) {
			return new WP_Error( 'freer_hub_no_package', __( 'No package attached yet.', 'freer-plugin-hub' ), array( 'status' => 404 ) );
		}

		wp_redirect( $url, 302 );
		exit;
	}
}
