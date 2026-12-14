<?php
/**
 * Pawstride — demo-content.php
 * Optional demo-content importer.
 *
 * ONLY runs when PAWSTRIDE_DEMO_CONTENT is defined as true (e.g. in wp-config.php).
 * This keeps the theme safe on production sites while letting you preview filler
 * content on a staging install.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'PAWSTRIDE_DEMO_CONTENT' ) || ! PAWSTRIDE_DEMO_CONTENT ) {
	return;
}

add_action( 'admin_init', 'pawstride_maybe_import_demo_content' );
function pawstride_maybe_import_demo_content() {
	if ( get_option( 'pawstride_demo_content_imported_v2', false ) ) {
		return;
	}

	$data_file = PAWSTRIDE_THEME_DIR . '/demo-content.json';
	if ( ! file_exists( $data_file ) ) {
		return;
	}

	$data = json_decode( file_get_contents( $data_file ), true );
	if ( ! is_array( $data ) ) {
		return;
	}

	foreach ( $data as $post_type => $items ) {
		if ( ! post_type_exists( $post_type ) ) {
			continue;
		}
		foreach ( $items as $item ) {
			// Skip items already imported (safe to re-run after theme updates).
			$existing = get_posts( array(
				'post_type'      => $post_type,
				'title'          => $item['title'],
				'posts_per_page' => 1,
				'post_status'    => 'any',
			) );
			if ( $existing ) {
				continue;
			}
			$post_id = wp_insert_post( array(
				'post_type'   => $post_type,
				'post_title'  => $item['title'],
				'post_content'=> $item['content'],
				'post_status' => 'publish',
			) );
			if ( $post_id && ! empty( $item['meta'] ) ) {
				foreach ( $item['meta'] as $key => $value ) {
					add_post_meta( $post_id, $key, $value, true );
				}
			}
		}
	}

	update_option( 'pawstride_demo_content_imported_v2', true );
}
