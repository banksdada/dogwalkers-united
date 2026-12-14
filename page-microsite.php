<?php
/**
 * Template Name: Microsite (full width)
 *
 * Pawstride — page-microsite.php
 * Full-width microsite page template (canonical location: theme root).
 *
 * @package Pawstride
 */

get_header();
?>

<main class="site-main paw-microsite" id="primary" role="main">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>

<?php get_footer(); ?>
