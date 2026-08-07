<?php
/**
 * Custom post type for distributable Freer plugins + meta fields.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Freer_Hub_CPT {

	const CPT = FREER_PLUGIN;

	public static function register() {
		$labels = array(
			'name'          => __( 'Freer Plugins', 'freer-plugin-hub' ),
			'singular_name' => __( 'Plugin', 'freer-plugin-hub' ),
			'menu_name'     => __( 'Freer Plugins', 'freer-plugin-hub' ),
			'edit_item'     => __( 'Edit Plugin', 'freer-plugin-hub' ),
			'view_item'     => __( 'View Plugin Page', 'freer-plugin-hub' ),
		);

		register_post_type( self::CPT, array(
			'labels'              => $labels,
			'public'              => true,
			'publicly_queryable'  => true,
			'show_in_menu'        => true,
			'menu_icon'           => 'dashicons-admin-plugins',
			'menu_position'       => 26,
			'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
			'has_archive'         => false,
			'rewrite'             => array( 'slug' => 'plugins', 'with_front' => false ),
			'show_in_rest'        => true,
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
		) );

		$meta = array(
			'freer_plugin_slug'              => array( 'type' => 'string',	'single' => true, 'sanitize_callback' => 'sanitize_title' ),
			'freer_plugin_version'           => array( 'type' => 'string',	'single' => true, 'sanitize_callback' => 'sanitize_text_field' ),
			'freer_plugin_zip_attachment_id' => array( 'type' => 'integer',	'single' => true, 'sanitize_callback' => 'absint' ),
			'freer_plugin_download_count'    => array( 'type' => 'integer',	'single' => true, 'sanitize_callback' => 'absint' ),
			'freer_plugin_requires'          => array( 'type' => 'string',	'single' => true, 'sanitize_callback' => 'sanitize_text_field' ),
			'freer_plugin_tested'            => array( 'type' => 'string',	'single' => true, 'sanitize_callback' => 'sanitize_text_field' ),
			'freer_plugin_changelog'         => array( 'type' => 'string',	'single' => true, 'sanitize_callback' => 'sanitize_textarea_field' ),
		);
		foreach ( $meta as $key => $args ) {
			register_post_meta( self::CPT, $key, array_merge( array( 'show_in_rest' => true, 'auth_callback' => '__return_true' ), $args ) );
		}
	}

	/** Get the distributed plugin post by slug. */
	public static function by_slug( $slug ) {
		$q = get_posts( array(
			'post_type'      => self::CPT,
			'post_status'    => 'publish',
			'meta_key'       => 'freer_plugin_slug',
			'meta_value'     => sanitize_title( $slug ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
		) );
		return $q ? $q[0] : 0;
	}

	public static function get( $post_id ) {
		return array(
			'id'          => $post_id,
			'slug'        => get_post_meta( $post_id, 'freer_plugin_slug', true ),
			'version'     => get_post_meta( $post_id, 'freer_plugin_version', true ) ?: '1.0.0',
			'attachment'  => (int) get_post_meta( $post_id, 'freer_plugin_zip_attachment_id', true ),
			'count'       => (int) get_post_meta( $post_id, 'freer_plugin_download_count', true ),
			'requires'    => get_post_meta( $post_id, 'freer_plugin_requires', true ) ?: '5.8',
			'tested'      => get_post_meta( $post_id, 'freer_plugin_tested', true ) ?: '6.6',
			'changelog'   => get_post_meta( $post_id, 'freer_plugin_changelog', true ),
			'title'       => get_the_title( $post_id ),
			'excerpt'     => get_the_excerpt( $post_id ),
			'url'         => get_permalink( $post_id ),
		);
	}

	public static function all() {
		$ids = get_posts( array(
			'post_type'      => self::CPT,
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'fields'         => 'ids',
		) );
		$out = array();
		foreach ( $ids as $id ) {
			$out[] = self::get( $id );
		}
		return $out;
	}
}
