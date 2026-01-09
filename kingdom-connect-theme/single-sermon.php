<?php
/**
 * The template for displaying single sermons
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
		<div class="page-content">

			<div class="kc-sermon-header" style="margin-bottom: 40px;">

				<?php
				// Get the Video URL from meta field
				$video_url = get_post_meta( get_the_ID(), '_kc_video_url', true );

				// If video exists, embed it automatically
				if ( $video_url ) :
					?>
					<div class="kc-video-container" style="margin-bottom: 20px;">
						<?php echo wp_oembed_get( $video_url ); ?>
					</div>
					<?php
				endif;

				// Get the Audio URL from meta field
				$audio_url = get_post_meta( get_the_ID(), '_kc_audio_url', true );

				// If audio exists, display it
				if ( $audio_url ) :
					?>
					<div class="kc-audio-container" style="margin-bottom: 20px;">
						<audio controls style="width: 100%;">
							<source src="<?php echo esc_url( $audio_url ); ?>" type="audio/mpeg">
							<?php esc_html_e( 'Your browser does not support the audio element.', 'kingdom-connect-theme' ); ?>
						</audio>
					</div>
					<?php
				endif;
				?>

				<h1 class="entry-title"><?php the_title(); ?></h1>

				<div class="kc-sermon-meta" style="color: var(--wp--preset--color--primary); margin-bottom: 20px;">
					<span class="kc-date"><?php echo get_the_date(); ?></span> | 
					<span class="kc-speaker">
						<?php
						// Get speakers from the kc_speaker taxonomy
						$speakers = get_the_terms( get_the_ID(), 'kc_speaker' );

						if ( $speakers && ! is_wp_error( $speakers ) ) {
							// Extract speaker names
							$speaker_names = wp_list_pluck( $speakers, 'name' );
							// Join multiple speakers with commas
							echo esc_html( implode( ', ', $speaker_names ) );
						} else {
							// Fallback if no speaker is set
							echo esc_html__( 'Guest Speaker', 'kingdom-connect-theme' );
						}
						?>
					</span>
				</div>

			</div>

			<div class="post-content">
				<?php the_content(); ?>
			</div>

			<?php wp_link_pages(); ?>

			<?php if ( has_tag() ) : ?>
				<div class="post-tags">
					<?php the_tags( '<span class="tag-links">' . esc_html__( 'Tagged ', 'kingdom-connect-theme' ), ', ', '</span>' ); ?>
				</div>
			<?php endif; ?>

		</div>

		<?php comments_template(); ?>

	</main>

	<?php
endwhile;

get_footer();
