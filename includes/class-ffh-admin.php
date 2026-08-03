<?php
/**
 * Admin: settings page + plugin list columns.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class FFH_Admin {

	public static function defaults() {
		return array(
			'gate_email' => 0,
		);
	}

	public static function register_settings() {
		register_setting( 'ffh_settings', 'ffh_settings', array(
			'type'              => 'array',
			'sanitize_callback' => array( __CLASS__, 'sanitize' ),
		) );
	}

	public static function sanitize( $in ) {
		$in  = is_array( $in ) ? $in : array();
		return array( 'gate_email' => ! empty( $in['gate_email'] ) ? 1 : 0 );
	}

	public static function menu() {
		add_submenu_page(
			'edit.php?post_type=' . FFH_CPT,
			__( 'Hub Settings', 'freeflow-plugin-hub' ),
			__( 'Settings', 'freeflow-plugin-hub' ),
			'manage_options',
			'ffh-settings',
			array( __CLASS__, 'settings_page' )
		);
	}

	public static function settings_page() {
		$s = FFH_Shortcodes::settings();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Freer Plugin Hub', 'freeflow-plugin-hub' ); ?></h1>
			<form method="post" action="options.php">
				<?php settings_fields( 'ffh_settings' ); ?>
				<table class="form-table">
					<tr>
						<th><label><?php esc_html_e( 'Email-capture download gate', 'freeflow-plugin-hub' ); ?></label></th>
						<td>
							<label><input type="checkbox" name="ffh_settings[gate_email]" value="1" <?php checked( $s['gate_email'], 1 ); ?> />
							<?php esc_html_e( 'Collect an email address before revealing the download link', 'freeflow-plugin-hub' ); ?></label>
							<p class="description"><?php esc_html_e( 'Leads are stored in this site (option ffh_emails) and the fffh_download_lead hook fires for your email plugin. Off = direct download, no email asked.', 'freeflow-plugin-hub' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button( __( 'Save Settings', 'freeflow-plugin-hub' ) ); ?>
			</form>

			<h2><?php esc_html_e( 'How to add a plugin', 'freeflow-plugin-hub' ); ?></h2>
			<ol>
				<li><?php esc_html_e( 'Add a FreeFlow Plugin post (title = plugin name).', 'freeflow-plugin-hub' ); ?></li>
				<li><?php esc_html_e( 'Set the slug meta to the plugin backup-folder name (e.g. freeflow-reviews).', 'freeflow-plugin-hub' ); ?></li>
				<li><?php esc_html_e( 'Upload its .zip via the Media Library and paste that attachment ID into the zip-attachment meta.', 'freeflow-plugin-hub' ); ?></li>
				<li><?php esc_html_e( 'Write the excerpt (card blurb) + full description in the editor.', 'freeflow-plugin-hub' ); ?></li>
				<li><?php esc_html_e( 'Publish. It appears on the freeflow_plugins page and at /plugins/<slug>/.', 'freeflow-plugin-hub' ); ?></li>
			</ol>
			<p><?php esc_html_e( 'Update channel: each FreeFlow plugin self-updates by checking /?ffhub_upd=<slug>.', 'freeflow-plugin-hub' ); ?></p>
		</div>
		<?php
	}

	public static function columns( $cols ) {
		return array(
			'cb'       => $cols['cb'],
			'title'    => __( 'Plugin', 'freeflow-plugin-hub' ),
			'ffh_slug' => __( 'Slug', 'freeflow-plugin-hub' ),
			'ffh_ver'  => __( 'Version', 'freeflow-plugin-hub' ),
			'ffh_dl'   => __( 'Downloads', 'freeflow-plugin-hub' ),
			'date'     => __( 'Date', 'freeflow-plugin-hub' ),
		);
	}

	public static function column_content( $column, $post_id ) {
		if ( 'ffh_slug' === $column ) {
			echo esc_html( get_post_meta( $post_id, 'ffhub_slug', true ) );
		} elseif ( 'ffh_ver' === $column ) {
			echo esc_html( get_post_meta( $post_id, 'ffhub_version', true ) );
		} elseif ( 'ffh_dl' === $column ) {
			echo (int) get_post_meta( $post_id, 'ffhub_download_count', true );
		}
	}
}
