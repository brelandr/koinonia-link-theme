<?php
/**
 * Default Header Template
 *
 * @package Koinonia_Link
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$site_name = get_bloginfo( 'name' );
$tagline   = get_bloginfo( 'description', 'display' );
$menu_orientation = get_theme_mod( 'koinonia_menu_orientation', 'horizontal' );
?>

<header id="site-header" class="site-header">
	<div class="site-header-container">
		<div class="site-branding">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} elseif ( $site_name ) {
				?>
				<div class="site-title">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<?php echo esc_html( $site_name ); ?>
					</a>
				</div>
				<?php if ( $tagline ) : ?>
					<p class="site-description"><?php echo esc_html( $tagline ); ?></p>
				<?php endif; ?>
			<?php } ?>
		</div>

		<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
			<span class="screen-reader-text"><?php esc_html_e( 'Primary Menu', 'koinonia-link' ); ?></span>
			<span aria-hidden="true"><?php esc_html_e( 'Menu', 'koinonia-link' ); ?></span>
		</button>

		<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'koinonia-link' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'container'      => false,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>
	</div>
</header>
