<?php
/**
 * Footer Functions
 *
 * @package Koinonia_Link
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get Footer Style
 */
function koinonia_get_footer_style() {
	return get_theme_mod( 'koinonia_footer_style', 'default' );
}

/**
 * Render Footer
 */
function koinonia_render_footer() {
	$footer_style = koinonia_get_footer_style();
	get_template_part( 'template-parts/footer', $footer_style );
}

/**
 * Get Footer Copyright Text
 */
function koinonia_get_footer_copyright() {
	$copyright = get_theme_mod( 'koinonia_footer_copyright', '' );
	if ( empty( $copyright ) ) {
		$copyright = sprintf(
			/* translators: %1$s: Year, %2$s: Site Name */
			esc_html__( '© %1$s %2$s. All rights reserved.', 'koinonia-link' ),
			date( 'Y' ),
			get_bloginfo( 'name' )
		);
	}
	return $copyright;
}
