<?php
/**
 * The template for displaying the footer
 *
 * @package Koinonia_Link
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

</main><!-- #main-content -->

<?php
// Check if Elementor is handling the footer.
if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) {
	koinonia_render_footer();
}
?>

<?php wp_footer(); ?>

</body>
</html>
