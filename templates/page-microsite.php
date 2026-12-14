<?php
/**
 * Pawstride — page-microsite.php
 * Full-width microsite page template.
 */

get_header(); ?>

<main class="site-main paw-microsite" id="primary" role="main">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>

<?php get_footer(); ?>
