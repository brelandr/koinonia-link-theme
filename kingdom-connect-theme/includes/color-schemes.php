<?php
/**
 * Color Scheme Functions
 *
 * @package Koinonia_Link
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get Available Color Schemes
 */
function koinonia_get_color_scheme_choices() {
	return array(
		'ocean'        => esc_html__( 'Ocean (Modern Blue)', 'koinonia-link' ),
		'traditional'  => esc_html__( 'Traditional (Classic)', 'koinonia-link' ),
		'vibrant'      => esc_html__( 'Vibrant (Energetic)', 'koinonia-link' ),
		'warm'         => esc_html__( 'Warm (Inviting)', 'koinonia-link' ),
		'cool'         => esc_html__( 'Cool (Calm)', 'koinonia-link' ),
		'elegant'      => esc_html__( 'Elegant (Sophisticated)', 'koinonia-link' ),
		'bold'         => esc_html__( 'Bold (Dynamic)', 'koinonia-link' ),
		'serene'       => esc_html__( 'Serene (Peaceful)', 'koinonia-link' ),
		'royal'        => esc_html__( 'Royal (Regal)', 'koinonia-link' ),
		'earth'        => esc_html__( 'Earth (Natural)', 'koinonia-link' ),
		'fire'         => esc_html__( 'Fire (Passionate)', 'koinonia-link' ),
		'water'        => esc_html__( 'Water (Refreshing)', 'koinonia-link' ),
	);
}

/**
 * Get Color Scheme Colors
 */
function koinonia_get_color_scheme_colors( $scheme = null ) {
	if ( null === $scheme ) {
		$scheme = get_theme_mod( 'koinonia_color_scheme', 'ocean' );
	}

	$schemes = array(
		'ocean' => array(
			'primary'   => '#0ea5e9',
			'secondary' => '#0f172a',
			'accent'    => '#38bdf8',
			'text'      => '#1e293b',
			'background' => '#ffffff',
		),
		'traditional' => array(
			'primary'   => '#8b4513',
			'secondary' => '#654321',
			'accent'    => '#daa520',
			'text'      => '#333333',
			'background' => '#f5f5dc',
		),
		'vibrant' => array(
			'primary'   => '#ff6b35',
			'secondary' => '#004e89',
			'accent'    => '#ffa726',
			'text'      => '#212121',
			'background' => '#ffffff',
		),
		'warm' => array(
			'primary'   => '#d2691e',
			'secondary' => '#8b4513',
			'accent'    => '#ff8c00',
			'text'      => '#2c1810',
			'background' => '#fff8dc',
		),
		'cool' => array(
			'primary'   => '#4a90e2',
			'secondary' => '#2c3e50',
			'accent'    => '#7fb3d3',
			'text'      => '#34495e',
			'background' => '#ecf0f1',
		),
		'elegant' => array(
			'primary'   => '#2c2c54',
			'secondary' => '#40407a',
			'accent'    => '#706fd3',
			'text'      => '#2c2c54',
			'background' => '#f8f8f8',
		),
		'bold' => array(
			'primary'   => '#e74c3c',
			'secondary' => '#c0392b',
			'accent'    => '#e67e22',
			'text'      => '#2c3e50',
			'background' => '#ffffff',
		),
		'serene' => array(
			'primary'   => '#5d9cec',
			'secondary' => '#4a89dc',
			'accent'    => '#a0d9ef',
			'text'      => '#434a54',
			'background' => '#f5f7fa',
		),
		'royal' => array(
			'primary'   => '#6c5ce7',
			'secondary' => '#4834d4',
			'accent'    => '#a29bfe',
			'text'      => '#2d3436',
			'background' => '#ffffff',
		),
		'earth' => array(
			'primary'   => '#8b7355',
			'secondary' => '#6b5b47',
			'accent'    => '#a0826d',
			'text'      => '#3e2723',
			'background' => '#faf8f3',
		),
		'fire' => array(
			'primary'   => '#ff5722',
			'secondary' => '#d84315',
			'accent'    => '#ff8a65',
			'text'      => '#212121',
			'background' => '#fff3e0',
		),
		'water' => array(
			'primary'   => '#00acc1',
			'secondary' => '#00838f',
			'accent'    => '#4dd0e1',
			'text'      => '#263238',
			'background' => '#e0f7fa',
		),
	);

	return isset( $schemes[ $scheme ] ) ? $schemes[ $scheme ] : $schemes['ocean'];
}
