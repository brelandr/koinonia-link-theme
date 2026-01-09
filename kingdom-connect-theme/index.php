<?php
/**
 * The main template file
 *
 * @package Koinonia_Link
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="content-area">
	<?php
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			get_template_part( 'template-parts/content', get_post_type() );
		}

		the_posts_navigation();
	} else {
		get_template_part( 'template-parts/content', 'none' );
	}
	?>
</div>

<?php
get_sidebar();
get_footer();
