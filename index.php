<?php
/**
 * Pawstride Microsite — index.php
 *
 * Required main template for a standalone WordPress theme.
 * WordPress will refuse to activate a theme without this file
 * (and style.css). This is the fallback template for the homepage,
 * archives and any post type without a more specific template.
 *
 * @package Pawstride
 */

get_header();
?>

<main class="site-main paw-microsite" id="primary" role="main">
	<div class="paw-container" style="padding-top:4rem;padding-bottom:4rem;">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<?php the_title( '<h1 class="paw-title" style="font-size:clamp(2rem,4vw,3rem);margin-bottom:1.5rem;">', '</h1>' ); ?>
					<div class="entry-content">
						<?php the_content(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<h1 class="paw-title" style="font-size:clamp(2rem,4vw,3rem);margin-bottom:1.5rem;"><?php esc_html_e( 'Nothing here yet', 'pawstride' ); ?></h1>
			<p class="paw-subtitle"><?php esc_html_e( 'Create a page, assign the “Microsite (full width)” template, and add the Pawstride blocks to build the homepage.', 'pawstride' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
