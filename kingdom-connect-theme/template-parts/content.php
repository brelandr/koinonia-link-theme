<?php
/**
 * Template part for displaying posts
 *
 * @package Koinonia_Link
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php
		if ( is_singular() ) {
			the_title( '<h1 class="entry-title">', '</h1>' );
		} else {
			the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
		}

		if ( 'post' === get_post_type() ) {
			?>
			<div class="entry-meta">
				<span class="posted-on">
					<?php echo esc_html( get_the_date() ); ?>
				</span>
				<span class="byline">
					<?php esc_html_e( 'by', 'koinonia-link' ); ?> <?php the_author(); ?>
				</span>
			</div>
			<?php
		}
		?>
	</header>

	<?php if ( has_post_thumbnail() && ! is_singular() ) : ?>
		<div class="post-thumbnail">
			<a href="<?php the_permalink(); ?>">
				<?php the_post_thumbnail( 'koinonia-featured' ); ?>
			</a>
		</div>
	<?php endif; ?>

	<div class="entry-content">
		<?php
		if ( is_singular() ) {
			the_content();
			wp_link_pages( array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'koinonia-link' ),
				'after'  => '</div>',
			) );
		} else {
			the_excerpt();
			?>
			<a href="<?php the_permalink(); ?>" class="button"><?php esc_html_e( 'Read More', 'koinonia-link' ); ?></a>
			<?php
		}
		?>
	</div>

	<?php if ( is_singular() ) : ?>
		<footer class="entry-footer">
			<?php
			$categories_list = get_the_category_list( ', ' );
			if ( $categories_list ) {
				printf( '<span class="cat-links">' . esc_html__( 'Posted in %s', 'koinonia-link' ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}

			$tags_list = get_the_tag_list( '', ', ' );
			if ( $tags_list ) {
				printf( '<span class="tags-links">' . esc_html__( 'Tagged %s', 'koinonia-link' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</footer>
	<?php endif; ?>
</article>
