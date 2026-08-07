<?php
/**
 * Single plugin landing page template (used automatically for freer_plugin posts).
 * Child-theme override: copy to your theme as single-freer-plugin.php.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$p = Freer_Hub_CPT::get( get_the_ID() );
$s = Freer_Hub_Shortcodes::settings();
?>
<div class="freer-hub-single" style="max-width:760px;margin:0 auto;padding:2rem 1.25rem">
	<div class="freer-hub-single__kicker" style="color:var(--freer-hub-accent,#7c5cff);font-size:.85rem;margin-bottom:.25rem"><?php esc_html_e( 'Free WordPress plugin by Jacob Frees', 'freer-plugin-hub' ); ?></div>
	<h1 class="freer-hub-single__title" style="margin:0 0 .5rem"><?php echo esc_html( get_the_title() ); ?></h1>
	<div class="freer-hub-single__meta" style="color:var(--jf-text-muted,#9a93b8);font-size:.9rem;margin-bottom:1.25rem">
		<?php echo esc_html( sprintf( __( 'Version %s &middot; Free &middot; %d downloads', 'freer-plugin-hub' ), $p['version'], $p['count'] ) ); ?>
	</div>

	<div class="freer-hub-single__actions" style="margin-bottom:1.5rem">
		<?php echo Freer_Hub_Shortcodes::button( $p, $s ); // phpcs:ignore ?>
	</div>

	<div class="freer-hub-single__desc" style="line-height:1.6"><?php the_content(); ?></div>

	<?php if ( $p['changelog'] ) : ?>
		<h2><?php esc_html_e( 'Changelog', 'freer-plugin-hub' ); ?></h2>
		<div style="white-space:pre-wrap"><?php echo esc_html( $p['changelog'] ); ?></div>
	<?php endif; ?>
</div>
<?php
get_footer();
