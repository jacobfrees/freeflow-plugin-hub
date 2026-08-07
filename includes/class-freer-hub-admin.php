<?php
/**
 * Admin: settings page + plugin list columns.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Freer_Hub_Admin {

	public static function defaults() {
		return array(
			'gate_email' => 0,
		);
	}

	public static function register_settings() {
		register_setting( 'freer_hub_settings', 'freer_hub_settings', array(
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
			'edit.php?post_type=' . FREER_PLUGIN,
			__( 'Hub Settings', 'freer-plugin-hub' ),
			__( 'Settings', 'freer-plugin-hub' ),
			'manage_options',
			'freer-hub-settings',
			array( __CLASS__, 'settings_page' )
		);
	}

	public static function settings_page() {
		$s = Freer_Hub_Shortcodes::settings();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Freer Plugin Hub', 'freer-plugin-hub' ); ?></h1>
			<form method="post" action="options.php">
				<?php settings_fields( 'freer_hub_settings' ); ?>
				<table class="form-table">
					<tr>
						<th><label><?php esc_html_e( 'Email-capture download gate', 'freer-plugin-hub' ); ?></label></th>
						<td>
							<label><input type="checkbox" name="freer_hub_settings[gate_email]" value="1" <?php checked( $s['gate_email'], 1 ); ?> />
							<?php esc_html_e( 'Collect an email address before revealing the download link', 'freer-plugin-hub' ); ?></label>
							<p class="description"><?php esc_html_e( 'Leads are stored in this site (option freer_hub_emails) and the freer_hub_download_lead hook fires for your email plugin. Off = direct download, no email asked.', 'freer-plugin-hub' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button( __( 'Save Settings', 'freer-plugin-hub' ) ); ?>
			</form>

			<h2><?php esc_html_e( 'How to add a plugin', 'freer-plugin-hub' ); ?></h2>
			<ol>
				<li><?php esc_html_e( 'Add a Freer Plugin post (title = plugin name).', 'freer-plugin-hub' ); ?></li>
				<li><?php esc_html_e( 'Set the slug meta to the plugin backup-folder name (e.g. freer-reviews).', 'freer-plugin-hub' ); ?></li>
				<li><?php esc_html_e( 'Upload its .zip via the Media Library and paste that attachment ID into the zip-attachment meta.', 'freer-plugin-hub' ); ?></li>
				<li><?php esc_html_e( 'Write the excerpt (card blurb) + full description in the editor.', 'freer-plugin-hub' ); ?></li>
				<li><?php esc_html_e( 'Publish. It appears on the freer_plugins page and at /plugins/<slug>/.', 'freer-plugin-hub' ); ?></li>
			</ol>
			<p><?php esc_html_e( 'Update channel: each Freer plugin self-updates by checking /?freer_hub_upd=<slug>.', 'freer-plugin-hub' ); ?></p>
		</div>
		<?php
	}

	public static function columns( $cols ) {
		return array(
			'cb'            => $cols['cb'],
			'title'         => __( 'Plugin', 'freer-plugin-hub' ),
			'freer_hub_slug' => __( 'Slug', 'freer-plugin-hub' ),
			'freer_hub_ver' => __( 'Version', 'freer-plugin-hub' ),
			'freer_hub_dl'  => __( 'Downloads', 'freer-plugin-hub' ),
			'date'          => __( 'Date', 'freer-plugin-hub' ),
		);
	}

	public static function column_content( $column, $post_id ) {
		if ( 'freer_hub_slug' === $column ) {
			echo esc_html( get_post_meta( $post_id, 'freer_plugin_slug', true ) );
		} elseif ( 'freer_hub_ver' === $column ) {
			echo esc_html( get_post_meta( $post_id, 'freer_plugin_version', true ) );
		} elseif ( 'freer_hub_dl' === $column ) {
			echo (int) get_post_meta( $post_id, 'freer_plugin_download_count', true );
		}
	}
}
