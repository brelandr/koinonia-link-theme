<?php
/**
 * Template Name: Plan Your Visit
 *
 * The template for displaying the Plan Your Visit page
 *
 * @package KingdomConnect
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();

while ( have_posts() ) :
	the_post();
	?>

	<main id="content" <?php post_class( 'site-main' ); ?>>

		<?php
		// Hero Section
		?>
		<div class="kc-visit-hero">
			<h1 class="entry-title"><?php the_title(); ?></h1>
		</div>

		<div class="page-content">
			<?php
			// Main Content (Elementor content)
			the_content();

			wp_link_pages();
			?>
		</div>

		<?php
		// Info Section - Hardcoded Layout
		?>
		<section class="kc-visit-info">
			<div class="kc-visit-grid">
				<?php
				// Column 1: Service Times
				?>
				<div class="kc-service-times">
					<h3><?php esc_html_e( 'Service Times', 'kingdom-connect-theme' ); ?></h3>
					<ul>
						<li><?php esc_html_e( 'Sundays at 9:00 AM & 11:00 AM', 'kingdom-connect-theme' ); ?></li>
						<li><?php esc_html_e( 'Wednesday Youth at 7:00 PM', 'kingdom-connect-theme' ); ?></li>
					</ul>
				</div>

				<?php
				// Column 2: Location
				?>
				<div class="kc-visit-map">
					<h3><?php esc_html_e( 'Our Location', 'kingdom-connect-theme' ); ?></h3>
					<div class="kc-map-placeholder">
						<?php
						$church_name = get_option( 'kc_church_name', '' );
						if ( $church_name ) {
							printf(
								/* translators: %s: Church name */
								esc_html__( 'Map for: %s', 'kingdom-connect-theme' ),
								esc_html( $church_name )
							);
						} else {
							esc_html_e( 'Map Loading...', 'kingdom-connect-theme' );
						}
						?>
					</div>
					<p class="kc-visit-address">
						<?php echo esc_html( get_option( 'kc_church_address', '123 Default St' ) ); ?>
					</p>
					<?php
					$church_phone = get_option( 'kc_church_phone', '' );
					if ( $church_phone ) {
						?>
						<p class="kc-visit-phone">
							<strong><?php esc_html_e( 'Phone:', 'kingdom-connect-theme' ); ?></strong>
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $church_phone ) ); ?>">
								<?php echo esc_html( $church_phone ); ?>
							</a>
						</p>
						<?php
					}
					?>
				</div>
			</div>
		</section>

		<?php comments_template(); ?>

	</main>

	<?php
endwhile;

get_footer();
