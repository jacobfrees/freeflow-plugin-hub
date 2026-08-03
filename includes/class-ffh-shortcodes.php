<?php
/**
 * Public shortcodes + single-plugin landing page template.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class FFH_Shortcodes {

	public static function init() {
		add_shortcode( 'freeflow_plugins', array( __CLASS__, 'plugins' ) );
		add_shortcode( 'freeflow_download', array( __CLASS__, 'download' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_filter( 'template_include', array( __CLASS__, 'template' ) );
	}

	public static function assets() {
		wp_register_style( 'ffh-front', FFH_URL . 'assets/css/ffh-front.css', array(), FFH_VERSION );
		wp_register_script( 'ffh-front', FFH_URL . 'assets/js/ffh-front.js', array( 'jquery' ), FFH_VERSION, true );
		wp_localize_script( 'ffh-front', 'FFH', array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'ffh_gate' ),
		) );
		if ( is_singular( FFH_CPT ) ) {
			wp_enqueue_style( 'ffh-front' );
			wp_enqueue_script( 'ffh-front' );
		}
	}

	public static function settings() {
		return wp_parse_args( get_option( 'ffh_settings', array() ), FFH_Admin::defaults() );
	}

	/** [freeflow_plugins] grid of all distributed plugins. */
	public static function plugins( $atts ) {
		$atts = shortcode_atts( array( 'title' => __( 'Freer Plugins', 'freeflow-plugin-hub' ) ), $atts, 'freeflow_plugins' );
		$all  = FFH_CPT::all();
		if ( empty( $all ) ) {
			return '';
		}

		wp_enqueue_style( 'ffh-front' );
		wp_enqueue_script( 'ffh-front' );
		$s = self::settings();

		ob_start();
		if ( $atts['title'] ) {
			echo '<h2 class="ffh-grid__title">' . esc_html( $atts['title'] ) . '</h2>';
		}
		echo '<div class="ffh-grid">';
		foreach ( $all as $p ) {
			echo '<div class="ffh-card">';
			echo '<div class="ffh-card__name">' . esc_html( $p['title'] ) . '</div>';
			echo '<div class="ffh-card__version">v' . esc_html( $p['version'] ) . ' &middot; Free</div>';
			if ( $p['excerpt'] ) {
				echo '<div class="ffh-card__desc">' . esc_html( $p['excerpt'] ) . '</div>';
			}
			echo '<div class="ffh-card__actions">';
			echo '<a class="ffh-btn" href="' . esc_url( $p['url'] ) . '">' . esc_html__( 'Details', 'freeflow-plugin-hub' ) . '</a>';
			echo self::button( $p, $s );
			echo '</div>';
			echo '</div>';
		}
		echo '</div>';
		return ob_get_clean();
	}

	/** [freeflow_download slug="x"] a single download CTA. */
	public static function download( $atts ) {
		$atts = shortcode_atts( array( 'slug' => '', 'text' => __( 'Download', 'freeflow-plugin-hub' ) ), $atts, 'freeflow_download' );
		$id   = FFH_CPT::by_slug( $atts['slug'] );
		if ( ! $id ) {
			return '';
		}
		$p = FFH_CPT::get( $id );
		wp_enqueue_style( 'ffh-front' );
		wp_enqueue_script( 'ffh-front' );
		return self::button( $p, self::settings() );
	}

	/** Download button or (if email gate on) a prompt that reveals the link. */
	public static function button( $p, $s ) {
		if ( ! empty( $s['gate_email'] ) ) {
			return '<button type="button" class="ffh-btn ffh-btn--gate" data-slug="' . esc_attr( $p['slug'] ) . '">' . esc_html__( 'Free Download', 'freeflow-plugin-hub' ) . '</button>
				<div class="ffh-gate" hidden><input type="email" class="ffh-gate__email" placeholder="' . esc_attr__( 'Enter email for the download link', 'freeflow-plugin-hub' ) . '" /><button type="button" class="ffh-btn ffh-gate__go">' . esc_html__( 'Get Link', 'freeflow-plugin-hub' ) . '</button><span class="ffh-gate__msg"></span></div>';
		}
		return '<a class="ffh-btn" href="' . esc_url( FFH_Download::download_url( $p['slug'] ) ) . '">' . esc_html__( 'Free Download', 'freeflow-plugin-hub' ) . '</a>';
	}

	/** Use our single-plugin landing template. */
	public static function template( $template ) {
		if ( is_singular( FFH_CPT ) ) {
			$ours = FFH_PATH . 'templates/single-ffhub_plugin.php';
			if ( file_exists( $ours ) ) {
				return $ours;
			}
		}
		return $template;
	}
}
