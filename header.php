<?php
/**
 * Pawstride — header.php
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#primary"><?php esc_html_e( 'Skip to content', 'pawstride' ); ?></a>
<header class="paw-navbar" role="banner">
	<div class="paw-container" style="display:flex;align-items:center;justify-content:space-between;height:100%;width:100%;">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="paw-navbar__logo" aria-label="Home"><?php bloginfo( 'name' ); ?></a>
		<button class="paw-navbar__toggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="primary-nav">&#9776;</button>
		<nav id="primary-nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary', 'pawstride' ); ?>">
			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'paw-navbar__menu',
					'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
				) );
				?>
			<?php else : ?>
				<ul class="paw-navbar__menu">
					<li><a class="paw-navbar__link" href="#home"><?php esc_html_e( 'Home', 'pawstride' ); ?></a></li>
					<li><a class="paw-navbar__link" href="#walkers"><?php esc_html_e( 'Walkers', 'pawstride' ); ?></a></li>
					<li><a class="paw-navbar__link" href="#routes"><?php esc_html_e( 'Routes', 'pawstride' ); ?></a></li>
					<li><a class="paw-navbar__link" href="#stats"><?php esc_html_e( 'Stats', 'pawstride' ); ?></a></li>
					<li><a class="paw-navbar__link" href="#join"><?php esc_html_e( 'Join', 'pawstride' ); ?></a></li>
				</ul>
			<?php endif; ?>
		</nav>
		<a href="#join" class="paw-navbar__cta"><?php _e( 'Become a Walker', 'pawstride' ); ?></a>
	</div>
</header>
