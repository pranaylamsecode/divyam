<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'astra-parent-style', get_template_directory_uri() . '/style.css' );
	wp_enqueue_style( 'divyam-child-style', get_stylesheet_uri(), array( 'astra-parent-style' ), '1.1.0' );
}, 99 );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 260,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );

	register_nav_menus( array(
		'divyam_primary'      => 'Primary Header Navigation',
		'divyam_footer_quick' => 'Footer Quick Links',
	) );
} );

/**
 * Automatically inject live Services posts as dropdown items under any "Services" nav menu item.
 */
add_filter( 'wp_nav_menu_objects', function ( $items, $args ) {
	if ( empty( $args->theme_location ) || 'divyam_primary' !== $args->theme_location ) {
		return $items;
	}

	$services_parent_id = 0;
	foreach ( $items as $item ) {
		if ( strcasecmp( trim( $item->title ), 'Services' ) === 0 && (int) $item->menu_item_parent === 0 ) {
			$services_parent_id = $item->ID;
			break;
		}
	}

	if ( ! $services_parent_id ) {
		return $items;
	}

	$services = get_posts( array(
		'post_type'      => 'divyam_service',
		'posts_per_page' => 10,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
		'post_status'    => 'publish',
	) );

	$order = count( $items ) + 1;
	foreach ( $services as $svc ) {
		$child                   = new stdClass();
		$child->ID               = 900000 + $svc->ID;
		$child->db_id            = $child->ID;
		$child->title            = $svc->post_title;
		$child->url              = get_permalink( $svc->ID );
		$child->menu_order       = $order++;
		$child->menu_item_parent = $services_parent_id;
		$child->type             = 'custom';
		$child->object           = 'custom';
		$child->object_id        = $svc->ID;
		$child->classes          = array( 'menu-item', 'ds-dynamic-service-item' );
		$child->target           = '';
		$child->attr_title       = '';
		$child->description      = '';
		$child->xfn              = '';
		$child->status           = 'publish';
		$items[]                 = $child;
	}

	return $items;
}, 10, 2 );
