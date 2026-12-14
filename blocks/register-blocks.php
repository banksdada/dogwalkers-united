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
	$title = esc_html( $attributes['title'] ?? 'Every walk tells a story' );
	$subtitle = esc_html( $attributes['subtitle'] ?? '' );
	ob_start(); ?>
	<section class="paw-hero">
		<?php if ( $video ) : ?>
			<video class="paw-hero-video" autoplay loop muted playsinline>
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
	<section class="paw-marquee-wrap">
		<div class="paw-container">
			<p class="paw-eyebrow">Our team, on the move</p>
			<div class="paw-marquee-track">
				<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
					<div class="paw-marquee-item">
						<img src="https://images.unsplash.com/photo-1548192641-ce94ede6143a?w=800&amp;q=80" alt="Walker with dog" loading="lazy">
					</div>
				<?php endfor; ?>
			</div>
		</div>
	</section>
	<?php return ob_get_clean();
}

/** Route map block render. */
function pawstride_render_pawstride_route_map( $attributes ) {
	ob_start(); ?>
	<section class="paw-section">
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
	<section class="paw-section paw-section--ink">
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
