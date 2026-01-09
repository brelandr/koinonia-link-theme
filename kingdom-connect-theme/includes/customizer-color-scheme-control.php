<?php
/**
 * Custom Color Scheme Control for Theme Customizer
 *
 * @package Koinonia_Link
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Color Scheme Custom Control
 */
class Koinonia_Color_Scheme_Control extends WP_Customize_Control {
	/**
	 * Control type
	 *
	 * @var string
	 */
	public $type = 'koinonia_color_scheme';

	/**
	 * Render the control's content
	 */
	public function render_content() {
		if ( empty( $this->choices ) ) {
			return;
		}

		$name = '_customize-radio-' . $this->id;
		$schemes = $this->choices; // Use the choices passed to the control.
		$scheme_colors = array();

		// Get colors for each scheme for preview.
		foreach ( $schemes as $scheme_key => $scheme_name ) {
			$scheme_colors[ $scheme_key ] = koinonia_get_color_scheme_colors( $scheme_key );
		}
		?>
		<?php if ( ! empty( $this->label ) ) : ?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<?php endif; ?>
		<?php if ( ! empty( $this->description ) ) : ?>
			<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
		<?php endif; ?>

		<div class="koinonia-color-scheme-selector" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 1rem; margin-top: 1rem; max-width: 100%;">
			<?php foreach ( $schemes as $scheme_key => $scheme_name ) : ?>
				<?php
				$colors = isset( $scheme_colors[ $scheme_key ] ) ? $scheme_colors[ $scheme_key ] : array();
				$primary = isset( $colors['primary'] ) ? $colors['primary'] : '#0ea5e9';
				$secondary = isset( $colors['secondary'] ) ? $colors['secondary'] : '#0f172a';
				$accent = isset( $colors['accent'] ) ? $colors['accent'] : '#38bdf8';
				$is_selected = ( $this->value() === $scheme_key );
				?>
				<label class="koinonia-color-scheme-option" data-scheme-value="<?php echo esc_attr( $scheme_key ); ?>" style="display: block; cursor: pointer; border: 2px solid <?php echo $is_selected ? esc_attr( $primary ) : '#ddd'; ?>; border-radius: 8px; padding: 1rem; text-align: center; transition: all 0.3s ease; background: #fff; position: relative; <?php echo $is_selected ? 'box-shadow: 0 0 0 3px rgba(' . esc_attr( $this->hex_to_rgb( $primary ) ) . ', 0.2);' : ''; ?>">
					<input type="radio" 
						name="<?php echo esc_attr( $name ); ?>" 
						value="<?php echo esc_attr( $scheme_key ); ?>" 
						id="<?php echo esc_attr( $this->id . '-' . $scheme_key ); ?>"
						<?php checked( $this->value(), $scheme_key ); ?>
						<?php $this->link(); ?>
						class="koinonia-scheme-radio"
						style="position: absolute; left: -9999px; width: 1px; height: 1px; opacity: 0; pointer-events: none;"
					/>
					
					<div class="color-preview" style="display: flex; gap: 4px; margin-bottom: 0.5rem; justify-content: center;">
						<span style="display: inline-block; width: 30px; height: 30px; border-radius: 4px; background-color: <?php echo esc_attr( $primary ); ?>; border: 1px solid rgba(0,0,0,0.1);" title="<?php echo esc_attr__( 'Primary', 'koinonia-link' ); ?>"></span>
						<span style="display: inline-block; width: 30px; height: 30px; border-radius: 4px; background-color: <?php echo esc_attr( $secondary ); ?>; border: 1px solid rgba(0,0,0,0.1);" title="<?php echo esc_attr__( 'Secondary', 'koinonia-link' ); ?>"></span>
						<span style="display: inline-block; width: 30px; height: 30px; border-radius: 4px; background-color: <?php echo esc_attr( $accent ); ?>; border: 1px solid rgba(0,0,0,0.1);" title="<?php echo esc_attr__( 'Accent', 'koinonia-link' ); ?>"></span>
					</div>
					
					<div class="scheme-name" style="font-size: 0.875rem; font-weight: 500; color: #333;">
						<?php echo esc_html( $scheme_name ); ?>
					</div>
					
					<?php if ( $is_selected ) : ?>
						<div style="margin-top: 0.5rem; font-size: 0.75rem; color: <?php echo esc_attr( $primary ); ?>; font-weight: 600;">
							✓ <?php esc_html_e( 'Active', 'koinonia-link' ); ?>
						</div>
					<?php endif; ?>
				</label>
			<?php endforeach; ?>
		</div>

		<style>
			.koinonia-color-scheme-selector {
				display: grid;
				grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
				gap: 1rem;
				margin-top: 1rem;
			}
			.koinonia-color-scheme-option {
				transition: all 0.3s ease;
			}
			.koinonia-color-scheme-option:hover {
				transform: translateY(-2px);
				box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
			}
			.koinonia-color-scheme-option input[type="radio"]:checked + * {
				font-weight: bold;
			}
			@media (max-width: 768px) {
				.koinonia-color-scheme-selector {
					grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
					gap: 0.75rem;
				}
			}
		</style>

		<script type="text/javascript">
		(function($) {
			'use strict';
			
			var settingId = '<?php echo esc_js( $this->id ); ?>';
			
			// Wait for Customizer to be ready
			wp.customize.bind('ready', function() {
				// Get the Customizer setting - try direct access first
				var setting = wp.customize(settingId);
				
				if (!setting) {
					// If setting not found immediately, try again after a short delay
					setTimeout(function() {
						setting = wp.customize(settingId);
						if (!setting) {
							console.error('Customizer setting not found: ' + settingId);
							return;
						}
						initColorSchemeHandler(setting);
					}, 200);
					return;
				}
				
				// Initialize the color scheme handler
				initColorSchemeHandler(setting);
			});
			
			// Helper function to convert hex to RGB
			function hexToRgb(hex) {
				hex = hex.replace('#', '');
				var r = parseInt(hex.substring(0, 2), 16);
				var g = parseInt(hex.substring(2, 4), 16);
				var b = parseInt(hex.substring(4, 6), 16);
				return r + ',' + g + ',' + b;
			}
			
			// Function to update visual state
			function updateVisualState(newValue) {
				// Update radio button checked states
				$('.koinonia-color-scheme-selector input[type="radio"]').each(function() {
					var $radio = $(this);
					var isChecked = $radio.val() === newValue;
					$radio.prop('checked', isChecked);
				});
				
				// Update visual indicators (active state styling)
				$('.koinonia-color-scheme-option').each(function() {
					var $option = $(this);
					var $radio = $option.find('input[type="radio"]');
					var schemeValue = $radio.val();
					var isActive = schemeValue === newValue;
					
					// Get colors from the data attributes or inline styles
					var $colorPreview = $option.find('.color-preview span').first();
					var primary = '#0ea5e9'; // default
					if ($colorPreview.length) {
						var bgColor = $colorPreview.css('background-color');
						if (bgColor) {
							// Convert rgb() to hex if needed
							if (bgColor.indexOf('rgb') === 0) {
								var rgb = bgColor.match(/\d+/g);
								if (rgb && rgb.length >= 3) {
									primary = '#' + 
										('0' + parseInt(rgb[0]).toString(16)).slice(-2) +
										('0' + parseInt(rgb[1]).toString(16)).slice(-2) +
										('0' + parseInt(rgb[2]).toString(16)).slice(-2);
								}
							} else {
								primary = bgColor;
							}
						}
					}
					
					if (isActive) {
						$option.addClass('active');
						// Update border and shadow
						$option.css({
							'border-color': primary,
							'box-shadow': '0 0 0 3px rgba(' + hexToRgb(primary) + ', 0.2)'
						});
						// Show "Active" indicator
						if ($option.find('.active-indicator').length === 0) {
							$option.find('.scheme-name').after('<div class="active-indicator" style="margin-top: 0.5rem; font-size: 0.75rem; color: ' + primary + '; font-weight: 600;">✓ Active</div>');
						}
					} else {
						$option.removeClass('active');
						// Reset border and shadow
						$option.css({
							'border-color': '#ddd',
							'box-shadow': 'none'
						});
						// Remove "Active" indicator
						$option.find('.active-indicator').remove();
					}
				});
			}
			
			// Initialize the color scheme handler
			function initColorSchemeHandler(setting) {
				// Update visual state on initial load
				updateVisualState(setting.get());
				
				// Handle label clicks to change scheme
				// Use a short timeout to ensure this runs after WordPress's automatic binding
				setTimeout(function() {
					$(document).off('click', '.koinonia-color-scheme-option').on('click', '.koinonia-color-scheme-option', function(e) {
						// Don't interfere if clicking the radio itself - let WordPress handle it
						if ($(e.target).is('input[type="radio"]')) {
							return;
						}
						
						var $option = $(this);
						var $radio = $option.find('input[type="radio"]');
						
						if (!$radio.length) {
							console.error('Radio button not found for scheme option');
							return;
						}
						
						var value = $radio.val();
						
						if (!value) {
							console.error('No value found for scheme option');
							return;
						}
						
						// Prevent default AFTER getting the value, but before label's default behavior
						e.preventDefault();
						e.stopPropagation();
						
						// Update radio button state first for immediate visual feedback
						$option.closest('.koinonia-color-scheme-selector').find('input[type="radio"]').prop('checked', false);
						$radio.prop('checked', true);
						
						// Set the setting directly using Customizer API - this is the most reliable method
						try {
							// Update visual state immediately for instant feedback
							updateVisualState(value);
							
							// Update the setting - this will trigger all bound handlers including the preview
							setting.set(value);
							
							// Also trigger the radio's change event to ensure WordPress Customizer sees it
							$radio.trigger('change');
						} catch (err) {
							console.error('Error setting customizer value:', err);
						}
					});
				}, 100);
				
				// Listen for setting changes to update UI visually (including from other sources)
				setting.bind(function(newValue) {
					// Small delay to ensure DOM is ready
					setTimeout(function() {
						updateVisualState(newValue);
					}, 10);
				});
			}
		})(jQuery);
		</script>
		<?php
	}

	/**
	 * Convert hex to RGB
	 *
	 * @param string $hex Hex color.
	 * @return string RGB color.
	 */
	private function hex_to_rgb( $hex ) {
		$hex = str_replace( '#', '', $hex );
		$r = hexdec( substr( $hex, 0, 2 ) );
		$g = hexdec( substr( $hex, 2, 2 ) );
		$b = hexdec( substr( $hex, 4, 2 ) );
		return $r . ',' . $g . ',' . $b;
	}
}
