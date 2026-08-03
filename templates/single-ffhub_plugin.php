<?php
/**
 * Single plugin landing page template (used automatically for ffhub_plugin posts).
 * Child-theme override: copy to your theme as single-ffhub_plugin.php.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$p = FFH_CPT::get( get_the_ID() );
$s = FFH_Shortcodes::settings();
?>
<div class="ffh-single" style="max-width:760px;margin:0 auto;padding:2rem 1.25rem">
	<div class="ffh-single__kicker" style="color:var(--ffh-accent,#7c5cff);font-size:.85rem;margin-bottom:.25rem"><?php esc_html_e( 'Free WordPress plugin by Jacob Frees', 'freeflow-plugin-hub' ); ?></div>
	<h1 class="ffh-single__title" style="margin:0 0 .5rem"><?php echo esc_html( get_the_title() ); ?></h1>
	<div class="ffh-single__meta" style="color:var(--jf-text-muted,#9a93b8);font-size:.9rem;margin-bottom:1.25rem">
		<?php echo esc_html( sprintf( __( 'Version %s &middot; Free &middot; %d downloads', 'freeflow-plugin-hub' ), $p['version'], $p['count'] ) ); ?>
	</div>

	<div class="ffh-single__actions" style="margin-bottom:1.5rem">
		<?php echo FFH_Shortcodes::button( $p, $s ); // phpcs:ignore ?>
	</div>

	<div class="ffh-single__desc" style="line-height:1.6"><?php the_content(); ?></div>

	<?php if ( $p['changelog'] ) : ?>
		<h2><?php esc_html_e( 'Changelog', 'freeflow-plugin-hub' ); ?></h2>
		<div style="white-space:pre-wrap"><?php echo esc_html( $p['changelog'] ); ?></div>
	<?php endif; ?>
</div>
<?php
get_footer();
