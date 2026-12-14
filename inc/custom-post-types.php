<?php
/**
 * Pawstride — custom-post-types.php
 * Dog walker profiles, dog profiles and walking routes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'pawstride_register_post_types' );
function pawstride_register_post_types() {
	// Dog walkers.
	register_post_type( 'dog_walker', array(
		'label'      => __( 'Dog Walkers', 'pawstride' ),
		'public'     => true,
		'has_archive' => true,
		'supports'   => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
		'show_in_rest' => true,
		'menu_icon'  => 'dashicons-dog',
		'rewrite'    => array( 'slug' => 'walkers' ),
	) );

	// Walking routes.
	register_post_type( 'walking_route', array(
		'label'      => __( 'Walking Routes', 'pawstride' ),
		'public'     => true,
		'has_archive' => true,
		'supports'   => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
		'show_in_rest' => true,
		'menu_icon'  => 'dashicons-map-marker',
		'rewrite'    => array( 'slug' => 'routes' ),
	) );

	// Dogs (demo profiles linked to a walker via the dog_walker meta field).
	register_post_type( 'dog', array(
		'label'      => __( 'Dogs', 'pawstride' ),
		'public'     => true,
		'has_archive' => true,
		'supports'   => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
		'show_in_rest' => true,
		'menu_icon'  => 'dashicons-paw',
		'rewrite'    => array( 'slug' => 'dogs' ),
	) );
}
