<?php
/**
 * Theme Customizer
 *
 * @package Koinonia_Link
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer Settings
 */
function koinonia_theme_customize_register( $wp_customize ) {
	// Add Color Scheme Section - Make it prominent.
	$wp_customize->add_section(
		'koinonia_color_scheme_section',
		array(
			'title'       => esc_html__( 'Color Scheme', 'koinonia-link' ),
			'description' => esc_html__( 'Choose from 12 beautiful color schemes designed specifically for churches. Each scheme includes carefully selected colors that work harmoniously together.', 'koinonia-link' ),
			'priority'    => 25, // Higher priority to show near top.
			'capability'  => 'edit_theme_options',
		)
	);

	// Color Scheme Setting - Use postMessage for live preview.
	$wp_customize->add_setting(
		'koinonia_color_scheme',
		array(
			'default'           => 'ocean',
			'sanitize_callback' => 'koinonia_sanitize_color_scheme',
			'transport'         => 'postMessage', // Changed to postMessage for live preview.
		)
	);

	// Color Scheme Control - Use custom control for visual preview.
	require_once KOINONIA_THEME_DIR . '/includes/customizer-color-scheme-control.php';
	
	$wp_customize->add_control(
		new Koinonia_Color_Scheme_Control(
			$wp_customize,
			'koinonia_color_scheme',
			array(
				'label'   => esc_html__( 'Choose Color Scheme', 'koinonia-link' ),
				'description' => esc_html__( 'Select a color scheme to instantly change the look of your site. Each scheme includes carefully chosen colors that work harmoniously together. You can customize individual colors below.', 'koinonia-link' ),
				'section' => 'koinonia_color_scheme_section',
				'choices' => koinonia_get_color_scheme_choices(),
			)
		)
	);

	// Get current scheme colors for defaults (will be updated via JS when scheme changes).
	$current_scheme = get_theme_mod( 'koinonia_color_scheme', 'ocean' );
	$scheme_colors = koinonia_get_color_scheme_colors( $current_scheme );
	
	// Check if user has customized colors (if not, use scheme defaults).
	$has_custom_colors = get_theme_mod( 'koinonia_custom_colors_set', false );

	// Primary Color Setting.
	$wp_customize->add_setting(
		'koinonia_primary_color',
		array(
			'default'           => $has_custom_colors ? get_theme_mod( 'koinonia_primary_color', isset( $scheme_colors['primary'] ) ? $scheme_colors['primary'] : '#0ea5e9' ) : ( isset( $scheme_colors['primary'] ) ? $scheme_colors['primary'] : '#0ea5e9' ),
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'koinonia_primary_color',
			array(
				'label'       => esc_html__( 'Primary Color', 'koinonia-link' ),
				'description' => esc_html__( 'Main brand color used for buttons, links, and highlights.', 'koinonia-link' ),
				'section'     => 'koinonia_color_scheme_section',
			)
		)
	);

	// Secondary Color Setting.
	$wp_customize->add_setting(
		'koinonia_secondary_color',
		array(
			'default'           => $has_custom_colors ? get_theme_mod( 'koinonia_secondary_color', isset( $scheme_colors['secondary'] ) ? $scheme_colors['secondary'] : '#0f172a' ) : ( isset( $scheme_colors['secondary'] ) ? $scheme_colors['secondary'] : '#0f172a' ),
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'koinonia_secondary_color',
			array(
				'label'       => esc_html__( 'Secondary Color', 'koinonia-link' ),
				'description' => esc_html__( 'Darker accent color used for headers and important elements.', 'koinonia-link' ),
				'section'     => 'koinonia_color_scheme_section',
			)
		)
	);

	// Accent Color Setting.
	$wp_customize->add_setting(
		'koinonia_accent_color',
		array(
			'default'           => $has_custom_colors ? get_theme_mod( 'koinonia_accent_color', isset( $scheme_colors['accent'] ) ? $scheme_colors['accent'] : '#38bdf8' ) : ( isset( $scheme_colors['accent'] ) ? $scheme_colors['accent'] : '#38bdf8' ),
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'koinonia_accent_color',
			array(
				'label'       => esc_html__( 'Accent Color', 'koinonia-link' ),
				'description' => esc_html__( 'Highlight color for special elements and hover states.', 'koinonia-link' ),
				'section'     => 'koinonia_color_scheme_section',
			)
		)
	);

	// Text Color Setting.
	$wp_customize->add_setting(
		'koinonia_text_color',
		array(
			'default'           => $has_custom_colors ? get_theme_mod( 'koinonia_text_color', isset( $scheme_colors['text'] ) ? $scheme_colors['text'] : '#1e293b' ) : ( isset( $scheme_colors['text'] ) ? $scheme_colors['text'] : '#1e293b' ),
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'koinonia_text_color',
			array(
				'label'       => esc_html__( 'Text Color', 'koinonia-link' ),
				'description' => esc_html__( 'Main text color for body content.', 'koinonia-link' ),
				'section'     => 'koinonia_color_scheme_section',
			)
		)
	);

	// Background Color Setting.
	$wp_customize->add_setting(
		'koinonia_background_color',
		array(
			'default'           => $has_custom_colors ? get_theme_mod( 'koinonia_background_color', isset( $scheme_colors['background'] ) ? $scheme_colors['background'] : '#ffffff' ) : ( isset( $scheme_colors['background'] ) ? $scheme_colors['background'] : '#ffffff' ),
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'koinonia_background_color',
			array(
				'label'       => esc_html__( 'Background Color', 'koinonia-link' ),
				'description' => esc_html__( 'Main background color for the site.', 'koinonia-link' ),
				'section'     => 'koinonia_color_scheme_section',
			)
		)
	);

	// Menu Background Color Setting.
	$wp_customize->add_setting(
		'koinonia_menu_background_color',
		array(
			'default'           => $has_custom_colors ? get_theme_mod( 'koinonia_menu_background_color', '#ffffff' ) : '#ffffff',
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'koinonia_menu_background_color',
			array(
				'label'       => esc_html__( 'Menu Background Color', 'koinonia-link' ),
				'description' => esc_html__( 'Background color for the navigation menu.', 'koinonia-link' ),
				'section'     => 'koinonia_color_scheme_section',
			)
		)
	);

	// Menu Text Color Setting.
	$wp_customize->add_setting(
		'koinonia_menu_text_color',
		array(
			'default'           => $has_custom_colors ? get_theme_mod( 'koinonia_menu_text_color', isset( $scheme_colors['text'] ) ? $scheme_colors['text'] : '#1e293b' ) : ( isset( $scheme_colors['text'] ) ? $scheme_colors['text'] : '#1e293b' ),
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'koinonia_menu_text_color',
			array(
				'label'       => esc_html__( 'Menu Text Color', 'koinonia-link' ),
				'description' => esc_html__( 'Text color for menu items.', 'koinonia-link' ),
				'section'     => 'koinonia_color_scheme_section',
			)
		)
	);

	// Menu Hover Color Setting.
	$wp_customize->add_setting(
		'koinonia_menu_hover_color',
		array(
			'default'           => $has_custom_colors ? get_theme_mod( 'koinonia_menu_hover_color', isset( $scheme_colors['primary'] ) ? $scheme_colors['primary'] : '#0ea5e9' ) : ( isset( $scheme_colors['primary'] ) ? $scheme_colors['primary'] : '#0ea5e9' ),
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'koinonia_menu_hover_color',
			array(
				'label'       => esc_html__( 'Menu Hover Color', 'koinonia-link' ),
				'description' => esc_html__( 'Color for menu items on hover.', 'koinonia-link' ),
				'section'     => 'koinonia_color_scheme_section',
			)
		)
	);


	// Add reset button using custom control.
	require_once KOINONIA_THEME_DIR . '/includes/customizer-reset-button-control.php';
	
	$wp_customize->add_setting(
		'koinonia_reset_colors_button',
		array(
			'default'           => '',
			'sanitize_callback' => '__return_empty_string',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		new Koinonia_Reset_Button_Control(
			$wp_customize,
			'koinonia_reset_colors_button',
			array(
				'label'       => esc_html__( 'Reset to Defaults', 'koinonia-link' ),
				'description' => esc_html__( 'Reset all custom colors to the default values for the selected color scheme.', 'koinonia-link' ),
				'section'     => 'koinonia_color_scheme_section',
			)
		)
	);

	// Add JavaScript to update color pickers when scheme changes.
	add_action( 'customize_controls_enqueue_scripts', 'koinonia_customizer_color_scheme_js' );

	// Add Menu Settings Section.
	$wp_customize->add_section(
		'koinonia_menu_section',
		array(
			'title'    => esc_html__( 'Menu Settings', 'koinonia-link' ),
			'priority' => 40,
		)
	);

	// Menu Orientation Setting.
	$wp_customize->add_setting(
		'koinonia_menu_orientation',
		array(
			'default'           => 'horizontal',
			'sanitize_callback' => 'koinonia_sanitize_menu_orientation',
			'transport'         => 'refresh',
		)
	);

	// Menu Orientation Control.
	$wp_customize->add_control(
		'koinonia_menu_orientation',
		array(
			'label'   => esc_html__( 'Menu Orientation', 'koinonia-link' ),
			'section' => 'koinonia_menu_section',
			'type'    => 'select',
			'choices' => array(
				'horizontal' => esc_html__( 'Horizontal', 'koinonia-link' ),
				'vertical'   => esc_html__( 'Vertical', 'koinonia-link' ),
			),
		)
	);

	// Add Header Settings Section.
	$wp_customize->add_section(
		'koinonia_header_section',
		array(
			'title'    => esc_html__( 'Header Settings', 'koinonia-link' ),
			'priority' => 50,
		)
	);

	// Header Style Setting.
	$wp_customize->add_setting(
		'koinonia_header_style',
		array(
			'default'           => 'default',
			'sanitize_callback' => 'koinonia_sanitize_header_style',
			'transport'         => 'refresh',
		)
	);

	// Header Style Control.
	$wp_customize->add_control(
		'koinonia_header_style',
		array(
			'label'   => esc_html__( 'Header Style', 'koinonia-link' ),
			'section' => 'koinonia_header_section',
			'type'    => 'select',
			'choices' => array(
				'default'  => esc_html__( 'Default', 'koinonia-link' ),
				'centered' => esc_html__( 'Centered', 'koinonia-link' ),
				'minimal'  => esc_html__( 'Minimal', 'koinonia-link' ),
				'sticky'   => esc_html__( 'Sticky Header', 'koinonia-link' ),
			),
		)
	);

	// Add Footer Settings Section.
	$wp_customize->add_section(
		'koinonia_footer_section',
		array(
			'title'    => esc_html__( 'Footer Settings', 'koinonia-link' ),
			'priority' => 60,
		)
	);

	// Footer Style Setting.
	$wp_customize->add_setting(
		'koinonia_footer_style',
		array(
			'default'           => 'default',
			'sanitize_callback' => 'koinonia_sanitize_footer_style',
			'transport'         => 'refresh',
		)
	);

	// Footer Style Control.
	$wp_customize->add_control(
		'koinonia_footer_style',
		array(
			'label'   => esc_html__( 'Footer Style', 'koinonia-link' ),
			'section' => 'koinonia_footer_section',
			'type'    => 'select',
			'choices' => array(
				'default'  => esc_html__( 'Default', 'koinonia-link' ),
				'minimal'  => esc_html__( 'Minimal', 'koinonia-link' ),
				'centered' => esc_html__( 'Centered', 'koinonia-link' ),
				'widgets'  => esc_html__( 'Widget Columns', 'koinonia-link' ),
			),
		)
	);

	// Footer Copyright Text.
	$wp_customize->add_setting(
		'koinonia_footer_copyright',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_textarea_field',
			'transport'         => 'refresh',
		)
	);

	$wp_customize->add_control(
		'koinonia_footer_copyright',
		array(
			'label'   => esc_html__( 'Footer Copyright Text', 'koinonia-link' ),
			'section' => 'koinonia_footer_section',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'koinonia_theme_customize_register' );


/**
 * Enqueue Customizer Control Scripts
 */
function koinonia_customizer_color_scheme_js() {
	wp_enqueue_script(
		'koinonia-customizer-color-scheme',
		KOINONIA_THEME_URI . '/assets/js/customizer-color-scheme.js',
		array( 'jquery', 'customize-controls' ),
		KOINONIA_THEME_VERSION,
		true
	);
}

/**
 * Sanitize Color Scheme
 */
function koinonia_sanitize_color_scheme( $input ) {
	$valid = koinonia_get_color_scheme_choices();
	return array_key_exists( $input, $valid ) ? $input : 'ocean';
}

/**
 * Sanitize Menu Orientation
 */
function koinonia_sanitize_menu_orientation( $input ) {
	$valid = array( 'horizontal', 'vertical' );
	return in_array( $input, $valid, true ) ? $input : 'horizontal';
}

/**
 * Sanitize Header Style
 */
function koinonia_sanitize_header_style( $input ) {
	$valid = array( 'default', 'centered', 'minimal', 'sticky' );
	return in_array( $input, $valid, true ) ? $input : 'default';
}

/**
 * Sanitize Footer Style
 */
function koinonia_sanitize_footer_style( $input ) {
	$valid = array( 'default', 'minimal', 'centered', 'widgets' );
	return in_array( $input, $valid, true ) ? $input : 'default';
}

/**
 * Enqueue Customizer Preview Script
 */
function koinonia_customize_preview_js() {
	wp_enqueue_script(
		'koinonia-customizer-preview',
		KOINONIA_THEME_URI . '/assets/js/customizer-preview.js',
		array( 'customize-preview', 'jquery' ),
		KOINONIA_THEME_VERSION,
		true
	);
	
	// Localize script with theme data.
	wp_localize_script(
		'koinonia-customizer-preview',
		'koinoniaCustomizerPreview',
		array(
			'themeUri' => KOINONIA_THEME_URI,
			'version'  => KOINONIA_THEME_VERSION,
		)
	);
}
add_action( 'customize_preview_init', 'koinonia_customize_preview_js' );

/**
 * Add Admin Notice with Link to Color Scheme Settings
 */
function koinonia_color_scheme_admin_notice() {
	$screen = get_current_screen();
	
	// Only show on relevant screens.
	if ( ! in_array( $screen->id, array( 'themes', 'appearance_page_koinonia-demo-setup', 'dashboard' ), true ) ) {
		return;
	}
	
	$current_scheme = get_theme_mod( 'koinonia_color_scheme', 'ocean' );
	$schemes = koinonia_get_color_scheme_choices();
	$scheme_name = isset( $schemes[ $current_scheme ] ) ? $schemes[ $current_scheme ] : $current_scheme;
	
	// Check if custom colors are set.
	$primary_color = get_theme_mod( 'koinonia_primary_color', '' );
	if ( empty( $primary_color ) ) {
		$colors = koinonia_get_color_scheme_colors( $current_scheme );
		$primary_color = isset( $colors['primary'] ) ? $colors['primary'] : '#0ea5e9';
	}
	
	$has_custom_colors = ! empty( get_theme_mod( 'koinonia_primary_color', '' ) ) || 
	                     ! empty( get_theme_mod( 'koinonia_secondary_color', '' ) ) ||
	                     ! empty( get_theme_mod( 'koinonia_accent_color', '' ) );
	?>
	<div class="notice notice-info is-dismissible">
		<p>
			<strong><?php esc_html_e( 'Koinonia Link Theme:', 'koinonia-link' ); ?></strong>
			<?php
			if ( $has_custom_colors ) {
				printf(
					/* translators: 1: Current color scheme name, 2: Link to customizer */
					esc_html__( 'Color scheme: %1$s (with custom colors). %2$s', 'koinonia-link' ),
					'<strong>' . esc_html( $scheme_name ) . '</strong>',
					'<a href="' . esc_url( admin_url( 'customize.php?autofocus[section]=koinonia_color_scheme_section' ) ) . '" class="button button-secondary" style="margin-left: 10px;">' . esc_html__( 'Customize Colors', 'koinonia-link' ) . '</a>'
				);
			} else {
				printf(
					/* translators: 1: Current color scheme name, 2: Link to customizer */
					esc_html__( 'Current color scheme: %1$s. %2$s', 'koinonia-link' ),
					'<strong>' . esc_html( $scheme_name ) . '</strong>',
					'<a href="' . esc_url( admin_url( 'customize.php?autofocus[section]=koinonia_color_scheme_section' ) ) . '" class="button button-secondary" style="margin-left: 10px;">' . esc_html__( 'Change Color Scheme', 'koinonia-link' ) . '</a>'
				);
			}
			?>
			<span style="display: inline-block; margin-left: 10px; vertical-align: middle;">
				<span style="display: inline-block; width: 20px; height: 20px; border-radius: 3px; background-color: <?php echo esc_attr( $primary_color ); ?>; border: 1px solid rgba(0,0,0,0.2); vertical-align: middle;" title="<?php echo esc_attr__( 'Primary Color', 'koinonia-link' ); ?>"></span>
			</span>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'koinonia_color_scheme_admin_notice' );

/**
 * Add Dashboard Widget for Theme Settings
 */
function koinonia_add_dashboard_widget() {
	wp_add_dashboard_widget(
		'koinonia_theme_settings',
		esc_html__( 'Koinonia Link Theme Settings', 'koinonia-link' ),
		'koinonia_dashboard_widget_content'
	);
}
add_action( 'wp_dashboard_setup', 'koinonia_add_dashboard_widget' );

/**
 * Dashboard Widget Content
 */
function koinonia_dashboard_widget_content() {
	$current_scheme = get_theme_mod( 'koinonia_color_scheme', 'ocean' );
	$schemes = koinonia_get_color_scheme_choices();
	$scheme_name = isset( $schemes[ $current_scheme ] ) ? $schemes[ $current_scheme ] : $current_scheme;
	$colors = koinonia_get_color_scheme_colors( $current_scheme );
	$menu_orientation = get_theme_mod( 'koinonia_menu_orientation', 'horizontal' );
	$header_style = get_theme_mod( 'koinonia_header_style', 'default' );
	$footer_style = get_theme_mod( 'koinonia_footer_style', 'default' );
	?>
	<div style="padding: 10px 0;">
		<p>
			<strong><?php esc_html_e( 'Color Scheme:', 'koinonia-link' ); ?></strong><br>
			<?php echo esc_html( $scheme_name ); ?>
			<span style="display: inline-block; width: 16px; height: 16px; border-radius: 3px; background-color: <?php echo esc_attr( $colors['primary'] ); ?>; border: 1px solid rgba(0,0,0,0.2); margin-left: 5px; vertical-align: middle;"></span>
			<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=koinonia_color_scheme_section' ) ); ?>" class="button button-small" style="margin-left: 10px;">
				<?php esc_html_e( 'Change', 'koinonia-link' ); ?>
			</a>
		</p>
		
		<p>
			<strong><?php esc_html_e( 'Menu Orientation:', 'koinonia-link' ); ?></strong><br>
			<?php echo esc_html( ucfirst( $menu_orientation ) ); ?>
			<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=koinonia_menu_section' ) ); ?>" class="button button-small" style="margin-left: 10px;">
				<?php esc_html_e( 'Change', 'koinonia-link' ); ?>
			</a>
		</p>
		
		<p>
			<strong><?php esc_html_e( 'Header Style:', 'koinonia-link' ); ?></strong><br>
			<?php echo esc_html( ucfirst( $header_style ) ); ?>
			<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=koinonia_header_section' ) ); ?>" class="button button-small" style="margin-left: 10px;">
				<?php esc_html_e( 'Change', 'koinonia-link' ); ?>
			</a>
		</p>
		
		<p>
			<strong><?php esc_html_e( 'Footer Style:', 'koinonia-link' ); ?></strong><br>
			<?php echo esc_html( ucfirst( $footer_style ) ); ?>
			<a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=koinonia_footer_section' ) ); ?>" class="button button-small" style="margin-left: 10px;">
				<?php esc_html_e( 'Change', 'koinonia-link' ); ?>
			</a>
		</p>
		
		<hr style="margin: 15px 0;">
		
		<p>
			<a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" class="button button-primary">
				<?php esc_html_e( 'Open Theme Customizer', 'koinonia-link' ); ?>
			</a>
		</p>
	</div>
	<?php
}
