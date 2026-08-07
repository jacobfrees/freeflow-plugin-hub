<?php
/**
 * Public shortcodes + single-plugin landing page template.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Freer_Hub_Shortcodes {

	public static function init() {
		add_shortcode( 'freer_plugins', array( __CLASS__, 'plugins' ) );
		add_shortcode( 'freer_hub_download', array( __CLASS__, 'download' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_filter( 'template_include', array( __CLASS__, 'template' ) );
	}

	public static function assets() {
		wp_register_style( 'freer-hub-front', FREER_PLUGIN_HUB_URL . 'assets/css/freer-hub-front.css', array(), FREER_PLUGIN_HUB_VERSION );
		wp_register_script( 'freer-hub-front', FREER_PLUGIN_HUB_URL . 'assets/js/freer-hub-front.js', array( 'jquery' ), FREER_PLUGIN_HUB_VERSION, true );
		wp_localize_script( 'freer-hub-front', 'FreerHub', array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'freer_hub_gate' ),
		) );
		if ( is_singular( FREER_PLUGIN ) ) {
			wp_enqueue_style( 'freer-hub-front' );
			wp_enqueue_script( 'freer-hub-front' );
		}
	}

	public static function settings() {
		return wp_parse_args( get_option( 'freer_hub_settings', array() ), Freer_Hub_Admin::defaults() );
	}

	/** [freer_plugins] grid of all distributed plugins. */
	public static function plugins( $atts ) {
		$atts = shortcode_atts( array( 'title' => __( 'Freer Plugins', 'freer-plugin-hub' ) ), $atts, 'freer_plugins' );
		$all  = Freer_Hub_CPT::all();
		if ( empty( $all ) ) {
			return '';
		}

		wp_enqueue_style( 'freer-hub-front' );
		wp_enqueue_script( 'freer-hub-front' );
		$s = self::settings();

		ob_start();
		if ( $atts['title'] ) {
			echo '<h2 class="freer-hub-grid__title">' . esc_html( $atts['title'] ) . '</h2>';
		}
		echo '<div class="freer-hub-grid">';
		foreach ( $all as $p ) {
			echo '<div class="freer-hub-card">';
			echo '<div class="freer-hub-card__name">' . esc_html( $p['title'] ) . '</div>';
			echo '<div class="freer-hub-card__version">v' . esc_html( $p['version'] ) . ' &middot; Free</div>';
			if ( $p['excerpt'] ) {
				echo '<div class="freer-hub-card__desc">' . esc_html( $p['excerpt'] ) . '</div>';
			}
			echo '<div class="freer-hub-card__actions">';
			echo '<a class="freer-hub-btn" href="' . esc_url( $p['url'] ) . '">' . esc_html__( 'Details', 'freer-plugin-hub' ) . '</a>';
			echo self::button( $p, $s );
			echo '</div>';
			echo '</div>';
		}
		echo '</div>';
		return ob_get_clean();
	}

	/** [freer_hub_download slug="x"] a single download CTA. */
	public static function download( $atts ) {
		$atts = shortcode_atts( array( 'slug' => '', 'text' => __( 'Download', 'freer-plugin-hub' ) ), $atts, 'freer_hub_download' );
		$id   = Freer_Hub_CPT::by_slug( $atts['slug'] );
		if ( ! $id ) {
			return '';
		}
		$p = Freer_Hub_CPT::get( $id );
		wp_enqueue_style( 'freer-hub-front' );
		wp_enqueue_script( 'freer-hub-front' );
		return self::button( $p, self::settings() );
	}

	/** Download button or (if email gate on) a prompt that reveals the link. */
	public static function button( $p, $s ) {
		if ( ! empty( $s['gate_email'] ) ) {
			return '<button type="button" class="freer-hub-btn freer-hub-btn--gate" data-slug="' . esc_attr( $p['slug'] ) . '">' . esc_html__( 'Free Download', 'freer-plugin-hub' ) . '</button>
				<div class="freer-hub-gate" hidden><input type="email" class="freer-hub-gate__email" placeholder="' . esc_attr__( 'Enter email for the download link', 'freer-plugin-hub' ) . '" /><button type="button" class="freer-hub-btn freer-hub-gate__go">' . esc_html__( 'Get Link', 'freer-plugin-hub' ) . '</button><span class="freer-hub-gate__msg"></span></div>';
		}
		return '<a class="freer-hub-btn" href="' . esc_url( Freer_Hub_Download::download_url( $p['slug'] ) ) . '">' . esc_html__( 'Free Download', 'freer-plugin-hub' ) . '</a>';
	}

	/** Use our single-plugin landing template. */
	public static function template( $template ) {
		if ( is_singular( FREER_PLUGIN ) ) {
			$ours = FREER_PLUGIN_HUB_PATH . 'templates/single-freer-plugin.php';
			if ( file_exists( $ours ) ) {
				return $ours;
			}
		}
		return $template;
	}
}
