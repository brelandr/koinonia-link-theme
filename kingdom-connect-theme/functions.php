<?php
/**
 * Koinonia Link Theme Functions
 *
 * A beautiful, modern WordPress theme designed specifically for churches.
 * Works seamlessly with Kingdom Connect plugin, Elementor, and Gutenberg.
 *
 * @package Koinonia_Link
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Define theme constants.
define( 'KOINONIA_THEME_VERSION', '1.0.0' );
define( 'KOINONIA_THEME_DIR', get_template_directory() );
define( 'KOINONIA_THEME_URI', get_template_directory_uri() );
define( 'KOINONIA_THEME_ASSETS_DIR', KOINONIA_THEME_DIR . '/assets' );
define( 'KOINONIA_THEME_ASSETS_URI', KOINONIA_THEME_URI . '/assets' );

// Set content width.
if ( ! isset( $content_width ) ) {
	$content_width = 1200;
}

/**
 * Theme Setup
 */
function koinonia_theme_setup() {
	// Load text domain.
	load_theme_textdomain( 'koinonia-link', KOINONIA_THEME_DIR . '/languages' );

	// Add theme support.
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'script',
		'style',
	) );
	add_theme_support( 'custom-logo', array(
		'height'      => 100,
		'width'       => 400,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );

	// Gutenberg support.
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-color-palette' );
	add_theme_support( 'editor-font-sizes' );

	// Register navigation menus.
	register_nav_menus( array(
		'primary'   => esc_html__( 'Primary Menu', 'koinonia-link' ),
		'footer'    => esc_html__( 'Footer Menu', 'koinonia-link' ),
		'social'    => esc_html__( 'Social Menu', 'koinonia-link' ),
	) );

	// Add image sizes.
	add_image_size( 'koinonia-featured', 1200, 675, true );
	add_image_size( 'koinonia-thumbnail', 400, 300, true );
	add_image_size( 'koinonia-medium', 800, 600, true );
}
add_action( 'after_setup_theme', 'koinonia_theme_setup' );

/**
 * Enqueue Scripts and Styles
 */
function koinonia_theme_scripts() {
	// Enqueue theme styles.
	wp_enqueue_style(
		'koinonia-theme-style',
		KOINONIA_THEME_URI . '/assets/css/style.css',
		array(),
		KOINONIA_THEME_VERSION
	);

	// Enqueue theme JavaScript.
	wp_enqueue_script(
		'koinonia-theme-script',
		KOINONIA_THEME_URI . '/assets/js/theme.js',
		array( 'jquery' ),
		KOINONIA_THEME_VERSION,
		true
	);

	// Enqueue color scheme styles.
	koinonia_enqueue_color_scheme();

	// Localize script for menu orientation.
	$menu_orientation = get_theme_mod( 'koinonia_menu_orientation', 'horizontal' );
	wp_localize_script(
		'koinonia-theme-script',
		'koinoniaTheme',
		array(
			'menuOrientation' => $menu_orientation,
			'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
			'nonce'           => wp_create_nonce( 'koinonia_theme_nonce' ),
		)
	);


	// Enqueue comment reply script.
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'koinonia_theme_scripts' );

/**
 * Enqueue Color Scheme
 */
function koinonia_enqueue_color_scheme() {
	$color_scheme = get_theme_mod( 'koinonia_color_scheme', 'ocean' );
	$scheme_file = KOINONIA_THEME_DIR . '/assets/css/color-schemes/' . sanitize_file_name( $color_scheme ) . '.css';

	if ( file_exists( $scheme_file ) ) {
		wp_enqueue_style(
			'koinonia-color-scheme',
			KOINONIA_THEME_URI . '/assets/css/color-schemes/' . sanitize_file_name( $color_scheme ) . '.css',
			array( 'koinonia-theme-style' ),
			KOINONIA_THEME_VERSION
		);
	}

	// Apply custom color overrides.
	koinonia_apply_custom_colors();

	// Integrate with Kingdom Connect plugin color settings if available.
	if ( class_exists( 'KC_Settings' ) ) {
		koinonia_integrate_plugin_colors();
	}
}

/**
 * Apply Custom Color Overrides
 */
function koinonia_apply_custom_colors() {
	// Get current scheme defaults.
	$current_scheme = get_theme_mod( 'koinonia_color_scheme', 'ocean' );
	$scheme_colors = koinonia_get_color_scheme_colors( $current_scheme );
	
	// Get custom colors (use custom if set, otherwise use scheme default).
	$primary_color   = get_theme_mod( 'koinonia_primary_color', '' );
	if ( empty( $primary_color ) ) {
		$primary_color = isset( $scheme_colors['primary'] ) ? $scheme_colors['primary'] : '#0ea5e9';
	}
	
	$secondary_color = get_theme_mod( 'koinonia_secondary_color', '' );
	if ( empty( $secondary_color ) ) {
		$secondary_color = isset( $scheme_colors['secondary'] ) ? $scheme_colors['secondary'] : '#0f172a';
	}
	
	$accent_color    = get_theme_mod( 'koinonia_accent_color', '' );
	if ( empty( $accent_color ) ) {
		$accent_color = isset( $scheme_colors['accent'] ) ? $scheme_colors['accent'] : '#38bdf8';
	}
	
	$text_color      = get_theme_mod( 'koinonia_text_color', '' );
	if ( empty( $text_color ) ) {
		$text_color = isset( $scheme_colors['text'] ) ? $scheme_colors['text'] : '#1e293b';
	}
	
	$background_color = get_theme_mod( 'koinonia_background_color', '' );
	if ( empty( $background_color ) ) {
		$background_color = isset( $scheme_colors['background'] ) ? $scheme_colors['background'] : '#ffffff';
	}
	
	$menu_bg_color   = get_theme_mod( 'koinonia_menu_background_color', '' );
	if ( empty( $menu_bg_color ) ) {
		$menu_bg_color = '#ffffff';
	}
	
	$menu_text_color  = get_theme_mod( 'koinonia_menu_text_color', '' );
	if ( empty( $menu_text_color ) ) {
		$menu_text_color = $text_color;
	}
	
	$menu_hover_color = get_theme_mod( 'koinonia_menu_hover_color', '' );
	if ( empty( $menu_hover_color ) ) {
		$menu_hover_color = $primary_color;
	}

	// Always apply colors (either custom or scheme defaults).
	$css = ':root {';
	$css .= '--koinonia-primary: ' . esc_attr( $primary_color ) . ' !important;';
	$css .= '--koinonia-secondary: ' . esc_attr( $secondary_color ) . ' !important;';
	$css .= '--koinonia-accent: ' . esc_attr( $accent_color ) . ' !important;';
	$css .= '--koinonia-text: ' . esc_attr( $text_color ) . ' !important;';
	$css .= '--koinonia-background: ' . esc_attr( $background_color ) . ' !important;';
	$css .= '--koinonia-menu-bg: ' . esc_attr( $menu_bg_color ) . ' !important;';
	$css .= '--koinonia-menu-text: ' . esc_attr( $menu_text_color ) . ' !important;';
	$css .= '--koinonia-menu-hover: ' . esc_attr( $menu_hover_color ) . ' !important;';
	$css .= '}';

	wp_add_inline_style( 'koinonia-theme-style', $css );
}

/**
 * Integrate with Kingdom Connect Plugin Colors
 */
function koinonia_integrate_plugin_colors() {
	$plugin_options = get_option( 'kc_general_settings', array() );

	if ( empty( $plugin_options ) ) {
		return;
	}

	$primary_color   = isset( $plugin_options['kc_primary_color'] ) ? $plugin_options['kc_primary_color'] : '';
	$secondary_color = isset( $plugin_options['kc_secondary_color'] ) ? $plugin_options['kc_secondary_color'] : '';
	$accent_color    = isset( $plugin_options['kc_accent_color'] ) ? $plugin_options['kc_accent_color'] : '';
	$text_color      = isset( $plugin_options['kc_text_color'] ) ? $plugin_options['kc_text_color'] : '';

	$css = '';
	if ( ! empty( $primary_color ) ) {
		$css .= '--koinonia-primary: ' . esc_attr( $primary_color ) . ';';
	}
	if ( ! empty( $secondary_color ) ) {
		$css .= '--koinonia-secondary: ' . esc_attr( $secondary_color ) . ';';
	}
	if ( ! empty( $accent_color ) ) {
		$css .= '--koinonia-accent: ' . esc_attr( $accent_color ) . ';';
	}
	if ( ! empty( $text_color ) ) {
		$css .= '--koinonia-text: ' . esc_attr( $text_color ) . ';';
	}

	if ( ! empty( $css ) ) {
		wp_add_inline_style( 'koinonia-theme-style', ':root {' . $css . '}' );
	}
}

/**
 * Register Widget Areas
 */
function koinonia_theme_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Sidebar', 'koinonia-link' ),
		'id'            => 'sidebar-1',
		'description'   => esc_html__( 'Add widgets here.', 'koinonia-link' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer Column 1', 'koinonia-link' ),
		'id'            => 'footer-1',
		'description'   => esc_html__( 'Add widgets to the first footer column.', 'koinonia-link' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer Column 2', 'koinonia-link' ),
		'id'            => 'footer-2',
		'description'   => esc_html__( 'Add widgets to the second footer column.', 'koinonia-link' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer Column 3', 'koinonia-link' ),
		'id'            => 'footer-3',
		'description'   => esc_html__( 'Add widgets to the third footer column.', 'koinonia-link' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer Column 4', 'koinonia-link' ),
		'id'            => 'footer-4',
		'description'   => esc_html__( 'Add widgets to the fourth footer column.', 'koinonia-link' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'koinonia_theme_widgets_init' );

/**
 * Add Body Classes
 */
function koinonia_theme_body_classes( $classes ) {
	// Add color scheme class.
	$color_scheme = get_theme_mod( 'koinonia_color_scheme', 'ocean' );
	$classes[] = 'koinonia-color-scheme-' . sanitize_html_class( $color_scheme );

	// Add menu orientation class.
	$menu_orientation = get_theme_mod( 'koinonia_menu_orientation', 'horizontal' );
	$classes[] = 'koinonia-menu-' . sanitize_html_class( $menu_orientation );

	// Add header style class.
	$header_style = get_theme_mod( 'koinonia_header_style', 'default' );
	$classes[] = 'koinonia-header-' . sanitize_html_class( $header_style );

	// Add footer style class.
	$footer_style = get_theme_mod( 'koinonia_footer_style', 'default' );
	$classes[] = 'koinonia-footer-' . sanitize_html_class( $footer_style );

	// Add Kingdom Connect plugin integration class.
	if ( class_exists( 'KC_Settings' ) ) {
		$classes[] = 'koinonia-kingdom-connect-active';
	}

	// Add Elementor class.
	if ( did_action( 'elementor/loaded' ) ) {
		$classes[] = 'koinonia-elementor-active';
	}

	return $classes;
}
add_filter( 'body_class', 'koinonia_theme_body_classes' );

/**
 * Elementor Compatibility
 */
function koinonia_theme_elementor_support() {
	// Register Elementor locations.
	if ( did_action( 'elementor/loaded' ) ) {
		add_action( 'elementor/theme/register_locations', 'koinonia_register_elementor_locations' );
	}
}
add_action( 'after_setup_theme', 'koinonia_theme_elementor_support' );

/**
 * Register Elementor Locations
 */
function koinonia_register_elementor_locations( $elementor_theme_manager ) {
	$elementor_theme_manager->register_all_core_location();
}

/**
 * Include Theme Customizer
 */
require_once KOINONIA_THEME_DIR . '/includes/customizer.php';

/**
 * Include Demo Data Setup
 */
require_once KOINONIA_THEME_DIR . '/includes/demo-setup.php';

/**
 * Include Header Functions
 */
require_once KOINONIA_THEME_DIR . '/includes/header-functions.php';

/**
 * Include Footer Functions
 */
require_once KOINONIA_THEME_DIR . '/includes/footer-functions.php';

/**
 * Include Color Scheme Functions
 */
require_once KOINONIA_THEME_DIR . '/includes/color-schemes.php';
