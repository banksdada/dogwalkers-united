<?php
/**
 * Pawstride — footer.php
 */

$accent = get_theme_mod( 'pawstride_accent_color', '#b45309' );
?>
<footer class="paw-footer" role="contentinfo">
	<div class="paw-container">
		<div class="paw-footer__grid">
			<div class="paw-footer__col">
				<h4><?php bloginfo( 'name' ); ?></h4>
				<ul>
					<li><a href="#home"><?php _e( 'Home', 'pawstride' ); ?></a></li>
					<li><a href="#walkers"><?php _e( 'Walkers', 'pawstride' ); ?></a></li>
					<li><a href="#routes"><?php _e( 'Routes', 'pawstride' ); ?></a></li>
					<li><a href="#stats"><?php _e( 'Stats', 'pawstride' ); ?></a></li>
				</ul>
			</div>
			<div class="paw-footer__col">
				<h4><?php _e( 'Community', 'pawstride' ); ?></h4>
				<ul>
					<li><a href="#join"><?php _e( 'Become a walker', 'pawstride' ); ?></a></li>
					<li><a href="#"><?php _e( 'Dog owner resources', 'pawstride' ); ?></a></li>
					<li><a href="#"><?php _e( 'Safety guidelines', 'pawstride' ); ?></a></li>
					<li><a href="#"><?php _e( 'Route library', 'pawstride' ); ?></a></li>
				</ul>
			</div>
			<div class="paw-footer__col">
				<h4><?php _e( 'Connect', 'pawstride' ); ?></h4>
				<ul>
					<li><a href="mailto:hello@pawstride.example"><?php _e( 'hello@pawstride.example', 'pawstride' ); ?></a></li>
					<li><a href="tel:02012345678">020 1234 5678</a></li>
					<li><a href="#">Instagram</a></li>
					<li><a href="#">Facebook</a></li>
				</ul>
			</div>
		</div>
		<div class="paw-footer__bottom">
			<p><?php printf( __( '&copy; %d Pawstride Dog Walkers Association. All rights reserved.', 'pawstride' ), date( 'Y' ) ); ?></p>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
