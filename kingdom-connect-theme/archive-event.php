<?php
/**
 * The template for displaying event archives
 *
 * @package KingdomConnect
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();
?>

<main id="content" class="site-main">

	<?php if ( apply_filters( 'kingdom_connect_page_title', true ) ) : ?>
		<div class="page-header">
			<?php
			the_archive_title( '<h1 class="entry-title">', '</h1>' );
			the_archive_description( '<p class="archive-description">', '</p>' );
			?>
		</div>
	<?php endif; ?>

	<div class="page-content">
		<?php if ( have_posts() ) : ?>
			<div class="kc-archive-grid">
				<?php
				while ( have_posts() ) {
					the_post();
					$post_link = get_permalink();
					$event_date = get_post_meta( get_the_ID(), '_kc_event_date', true );
					?>
					<article class="kc-sermon-card">
						<a href="<?php echo esc_url( $post_link ); ?>" class="kc-sermon-card-link">
							<?php
							// Display Featured Image
							if ( has_post_thumbnail() ) {
								the_post_thumbnail( 'medium', array( 'class' => 'kc-sermon-card-image' ) );
							}
							?>

							<div class="kc-sermon-card-content">
								<?php
								// Display Title (H3)
								printf( '<h3 class="kc-sermon-card-title">%s</h3>', wp_kses_post( get_the_title() ) );

								// Display Event Date from meta field
								if ( $event_date ) {
									$formatted_date = date_i18n( get_option( 'date_format' ), strtotime( $event_date ) );
									printf(
										'<div class="kc-sermon-card-date">%s</div>',
										esc_html( $formatted_date )
									);
								} else {
									// Fallback to publish date if event date is not set
									printf(
										'<div class="kc-sermon-card-date">%s</div>',
										esc_html( get_the_date() )
									);
								}
								?>
							</div>
						</a>
					</article>
					<?php
				}
				?>
			</div>
		<?php else : ?>
			<p><?php echo esc_html__( 'No events found.', 'kingdom-connect-theme' ); ?></p>
		<?php endif; ?>
	</div>

	<?php
	global $wp_query;
	if ( $wp_query->max_num_pages > 1 ) :
		$prev_arrow = is_rtl() ? '&rarr;' : '&larr;';
		$next_arrow = is_rtl() ? '&larr;' : '&rarr;';
		?>
		<nav class="pagination">
			<div class="nav-previous">
				<?php
				/* translators: %s: HTML entity for arrow character. */
				previous_posts_link( sprintf( esc_html__( '%s Previous', 'kingdom-connect-theme' ), sprintf( '<span class="meta-nav">%s</span>', $prev_arrow ) ) );
				?>
			</div>
			<div class="nav-next">
				<?php
				/* translators: %s: HTML entity for arrow character. */
				next_posts_link( sprintf( esc_html__( 'Next %s', 'kingdom-connect-theme' ), sprintf( '<span class="meta-nav">%s</span>', $next_arrow ) ) );
				?>
			</div>
		</nav>
	<?php endif; ?>

</main>

<?php
get_footer();
