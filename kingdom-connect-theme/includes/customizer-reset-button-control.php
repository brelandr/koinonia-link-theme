<?php
/**
 * Custom Reset Button Control for Theme Customizer
 *
 * @package Koinonia_Link
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reset Button Custom Control
 */
class Koinonia_Reset_Button_Control extends WP_Customize_Control {
	/**
	 * Control type
	 *
	 * @var string
	 */
	public $type = 'koinonia_reset_button';

	/**
	 * Render the control's content
	 */
	public function render_content() {
		?>
		<div class="koinonia-reset-colors-control">
			<?php if ( ! empty( $this->label ) ) : ?>
				<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
			<?php endif; ?>
			<?php if ( ! empty( $this->description ) ) : ?>
				<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
			<?php endif; ?>
			<button type="button" class="button button-secondary koinonia-reset-colors-btn" style="margin-top: 10px;">
				<?php esc_html_e( 'Reset to Scheme Defaults', 'koinonia-link' ); ?>
			</button>
		</div>
		<?php
	}
}
