<?php
/**
 * Default Footer Template
 *
 * @package Koinonia_Link
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer_style = koinonia_get_footer_style();
?>

<footer id="site-footer" class="site-footer">
	<div class="site-footer-container">
		<?php if ( 'widgets' === $footer_style && is_active_sidebar( 'footer-1' ) ) : ?>
			<div class="site-footer-widgets">
				<?php
				for ( $i = 1; $i <= 4; $i++ ) {
					if ( is_active_sidebar( 'footer-' . $i ) ) {
						?>
						<div class="footer-widget-area footer-widget-<?php echo esc_attr( $i ); ?>">
							<?php dynamic_sidebar( 'footer-' . $i ); ?>
						</div>
						<?php
					}
				}
				?>
			</div>
		<?php endif; ?>

		<?php
		// Footer menu.
		if ( has_nav_menu( 'footer' ) ) {
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'menu_id'        => 'footer-menu',
					'container'      => 'nav',
					'container_class' => 'footer-navigation',
					'depth'          => 1,
				)
			);
		}
		?>

		<div class="site-footer-copyright">
			<?php echo wp_kses_post( koinonia_get_footer_copyright() ); ?>
		</div>
	</div>
</footer>
