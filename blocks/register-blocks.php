<?php
/**
 * Pawstride — blocks/register-blocks.php
 * Registers the microsite Gutenberg blocks.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'pawstride_register_blocks' );
function pawstride_register_blocks() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}

	$blocks = array(
		'pawstride/hero-video',
		'pawstride/moving-marquee',
		'pawstride/route-map',
		'pawstride/stats-dashboard',
		'pawstride/cartoon-illustrations',
		'pawstride/join-cta',
	);

	foreach ( $blocks as $block ) {
		$args = array(
			'render_callback' => 'pawstride_render_' . str_replace( array( '/', '-' ), '_', $block ),
		);
		if ( 'pawstride/hero-video' === $block ) {
			$args['attributes'] = array(
				'videoUrl' => array( 'type' => 'string', 'default' => '' ),
				'title'    => array( 'type' => 'string', 'default' => '' ),
				'subtitle' => array( 'type' => 'string', 'default' => '' ),
			);
		}
		register_block_type( $block, $args );
	}
}

/** Hero video block render. */
function pawstride_render_pawstride_hero_video( $attributes ) {
	$video = esc_url( $attributes['videoUrl'] ?? '' );
	if ( '' === $video ) {
		// Placeholder demo video — replace with your own footage via the block settings.
		$video = 'https://media.w3.org/2010/05/sintel/trailer.mp4';
	}
	$title = esc_html( $attributes['title'] ?: 'Every walk tells a story' );
	$subtitle = esc_html( $attributes['subtitle'] ?? '' );
	if ( '' === $subtitle ) {
		$subtitle = 'Trusted local walkers, mapped routes and photo updates after every walk.';
	}
	ob_start(); ?>
	<section class="paw-hero" id="home">
		<?php if ( $video ) : ?>
			<video class="paw-hero-video" autoplay loop muted playsinline poster="https://images.unsplash.com/photo-1530281700549-e82e7bf110d6?w=1600&amp;q=80">
				<source src="<?php echo $video; ?>" type="video/mp4">
			</video>
		<?php endif; ?>
		<div class="paw-hero__overlay">
			<div class="paw-container">
				<div class="paw-hero__content">
					<div class="paw-hero__left">
						<p class="paw-eyebrow">Now accepting members</p>
						<h1 class="paw-hero__title"><?php echo $title; ?></h1>
						<?php if ( $subtitle ) : ?><p class="paw-subtitle"><?php echo $subtitle; ?></p><?php endif; ?>
						<a href="#walkers" class="paw-btn paw-btn--gold">Meet the Walkers</a>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php return ob_get_clean();
}

/** Moving marquee block render. */
function pawstride_render_pawstride_moving_marquee( $attributes ) {
	ob_start(); ?>
	<section class="paw-marquee-wrap" id="walkers">
		<div class="paw-container">
			<p class="paw-eyebrow">Our team, on the move</p>
			<div class="paw-marquee-track">
				<?php
				$marquee_images = array(
					array( 'https://images.unsplash.com/photo-1517849845537-4d257902454a?w=800&q=80', 'Pug puppy resting after a walk' ),
					array( 'https://images.unsplash.com/photo-1537151625747-768eb6cf92b2?w=800&q=80', 'Puppy walking on grass' ),
					array( 'https://images.unsplash.com/photo-1530281700549-e82e7bf110d6?w=800&q=80', 'Dog running on the beach' ),
					array( 'https://images.unsplash.com/photo-1558788353-f76d92427f16?w=800&q=80', 'Golden retriever smiling' ),
					array( 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=800&q=80', 'Puppy out on a walk' ),
					array( 'https://images.unsplash.com/photo-1477884213360-7e9d7dcc1e48?w=800&q=80', 'Dog exploring outdoors' ),
				);
				foreach ( $marquee_images as $marquee_image ) :
					?>
					<div class="paw-marquee-item">
						<img src="<?php echo esc_url( $marquee_image[0] ); ?>" alt="<?php echo esc_attr( $marquee_image[1] ); ?>" loading="lazy">
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php return ob_get_clean();
}

/** Route map block render. */
function pawstride_render_pawstride_route_map( $attributes ) {
	ob_start(); ?>
	<section class="paw-section" id="routes">
		<div class="paw-container">
			<p class="paw-eyebrow">Walking routes</p>
			<h2 class="paw-title paw-title--serif" style="font-size:clamp(1.8rem,3vw,2.6rem);">Mapped for safety</h2>
			<div class="paw-map-wrap" id="paw-map-wrap"><div id="paw-map"></div></div>
			<p class="paw-map-caption">Interactive walking-route map &mdash; click a marker for route details.</p>
		</div>
	</section>
	<?php return ob_get_clean();
}

/** Stats dashboard block render. */
function pawstride_render_pawstride_stats_dashboard( $attributes ) {
	ob_start(); ?>
	<section class="paw-section paw-section--ink" id="stats">
		<div class="paw-container">
			<p class="paw-eyebrow">By the numbers</p>
			<h2 class="paw-title paw-title--serif" style="font-size:clamp(1.8rem,3vw,2.8rem);">Our impact</h2>
			<div class="paw-dashboard">
				<div class="paw-stat paw-stat--gold"><div class="paw-stat__number" data-target="4200">0</div><div class="paw-stat__label">Dogs walked</div></div>
				<div class="paw-stat"><div class="paw-stat__number" data-target="180">0</div><div class="paw-stat__label">Walks per week</div></div>
				<div class="paw-stat paw-stat--gold"><div class="paw-stat__number" data-target="24">0</div><div class="paw-stat__label">Vetted walkers</div></div>
				<div class="paw-stat"><div class="paw-stat__number" data-target="99">0</div><div class="paw-stat__label">% happy owners</div></div>
			</div>
			<div class="paw-bento" style="margin-top:4rem;">
				<div class="paw-bento__tile"><span class="paw-bento__icon">🐾</span><div class="paw-bento__title">Routes mapped</div><div class="paw-bento__value">64</div></div>
				<div class="paw-bento__tile"><span class="paw-bento__icon">🦴</span><div class="paw-bento__title">Avg walk length</div><div class="paw-bento__value">42 min</div></div>
				<div class="paw-bento__tile"><span class="paw-bento__icon">🕒</span><div class="paw-bento__title">Response time</div><div class="paw-bento__value">&lt; 15 min</div></div>
				<div class="paw-bento__tile"><span class="paw-bento__icon">🎗️</span><div class="paw-bento__title">First-aid certified</div><div class="paw-bento__value">100%</div></div>
			</div>
		</div>
	</section>
	<?php return ob_get_clean();
}

/** Cartoon illustrations block render. */
function pawstride_render_pawstride_cartoon_illustrations( $attributes ) {
	ob_start(); ?>
	<section class="paw-section paw-section--stone paw-cartoons">
		<div class="paw-container">
			<p class="paw-eyebrow">Premium details</p>
			<h2 class="paw-title paw-title--serif" style="font-size:clamp(1.8rem,3vw,2.6rem);">Every little detail matters</h2>
			<p class="paw-subtitle" style="margin-top:1rem;">Vet-checked walkers, route maps and photo updates after every stroll &mdash; professional standards for dog walking.</p>
		</div>
	</section>
	<?php return ob_get_clean();
}

/** Join CTA block render (target for the Join menu link). */
function pawstride_render_pawstride_join_cta( $attributes ) {
	ob_start(); ?>
	<section class="paw-section paw-join" id="join">
		<div class="paw-container">
			<div class="paw-join__grid">
				<div class="paw-join__media" aria-hidden="true">
					<img class="paw-join__img paw-join__img--1" src="https://images.unsplash.com/photo-1517849845537-4d257902454a?w=800&amp;q=80" alt="" loading="lazy">
					<img class="paw-join__img paw-join__img--2" src="https://images.unsplash.com/photo-1530281700549-e82e7bf110d6?w=800&amp;q=80" alt="" loading="lazy">
					<img class="paw-join__img paw-join__img--3" src="https://images.unsplash.com/photo-1558788353-f76d92427f16?w=800&amp;q=80" alt="" loading="lazy">
				</div>
				<div class="paw-join__card">
					<p class="paw-eyebrow">Join Pawstride</p>
					<h2 class="paw-title paw-title--serif" style="font-size:clamp(1.8rem,3vw,2.6rem);">Become a dog walker</h2>
					<p class="paw-subtitle" style="margin:0.75rem 0 1.5rem;">Love dogs and the outdoors? Join our vetted walker team, pick up walks near you and get paid to explore.</p>
					<form id="paw-join-form" class="paw-join__form" method="post">
						<div class="paw-join__field">
							<label for="paw-join-name"><?php esc_html_e( 'Full name', 'pawstride' ); ?></label>
							<input id="paw-join-name" name="name" type="text" required autocomplete="name">
						</div>
						<div class="paw-join__field">
							<label for="paw-join-email"><?php esc_html_e( 'Email address', 'pawstride' ); ?></label>
							<input id="paw-join-email" name="email" type="email" required autocomplete="email">
						</div>
						<div class="paw-join__field">
							<label for="paw-join-phone"><?php esc_html_e( 'Phone (optional)', 'pawstride' ); ?></label>
							<input id="paw-join-phone" name="phone" type="tel" autocomplete="tel">
						</div>
						<div class="paw-join__field">
							<label for="paw-join-experience"><?php esc_html_e( 'Experience with dogs', 'pawstride' ); ?></label>
							<select id="paw-join-experience" name="experience">
								<option><?php esc_html_e( 'No experience yet', 'pawstride' ); ?></option>
								<option><?php esc_html_e( 'Own dogs', 'pawstride' ); ?></option>
								<option><?php esc_html_e( 'Professional experience', 'pawstride' ); ?></option>
							</select>
						</div>
						<div class="paw-join__field">
							<label for="paw-join-message"><?php esc_html_e( 'Message', 'pawstride' ); ?></label>
							<textarea id="paw-join-message" name="message" rows="4" placeholder="<?php esc_attr_e( 'Tell us about you and the dogs you love walking…', 'pawstride' ); ?>"></textarea>
						</div>
						<button class="paw-btn paw-btn--gold" type="submit"><?php esc_html_e( 'Apply to join', 'pawstride' ); ?></button>
						<p class="paw-join__note"><?php esc_html_e( 'Demo form — submitting prepares an email with your details.', 'pawstride' ); ?></p>
					</form>
					<div id="paw-join-success" class="paw-join__success" hidden>
						<h3><?php esc_html_e( 'Thank you!', 'pawstride' ); ?></h3>
						<p><?php esc_html_e( 'Your application is ready to send. Tap below to open it in your email app.', 'pawstride' ); ?></p>
						<a id="paw-join-mailto" class="paw-btn paw-btn--gold" href="mailto:hello@pawstride.example"><?php esc_html_e( 'Send application by email', 'pawstride' ); ?></a>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php return ob_get_clean();
}
