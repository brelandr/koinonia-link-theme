<?php
/**
 * Header Functions
 *
 * @package Koinonia_Link
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get Header Style
 */
function koinonia_get_header_style() {
	return get_theme_mod( 'koinonia_header_style', 'default' );
}

/**
 * Render Header
 */
function koinonia_render_header() {
	$header_style = koinonia_get_header_style();
	get_template_part( 'template-parts/header', $header_style );
}
