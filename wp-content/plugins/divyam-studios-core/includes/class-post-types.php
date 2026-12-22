<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Divyam_Post_Types {

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_all' ) );
	}

	public static function register_all() {
		// 1. Services CPT
		register_post_type(
			'divyam_service',
			array(
				'labels'       => array(
					'name'               => 'Services',
					'singular_name'      => 'Service',
					'add_new'            => 'Add Service',
					'add_new_item'       => 'Add New Service',
					'edit_item'          => 'Edit Service',
					'new_item'           => 'New Service',
					'view_item'          => 'View Service',
					'search_items'       => 'Search Services',
					'not_found'          => 'No services found',
				),
				'public'       => true,
				'has_archive'  => false,
				'rewrite'      => array( 'slug' => 'services', 'with_front' => false ),
				'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
				'show_in_rest' => true,
				'menu_icon'    => 'dashicons-video-alt3',
				'show_in_menu' => 'divyam-studios',
			)
		);

		// 2. Portfolio CPT
		register_post_type(
			'divyam_portfolio',
			array(
				'labels'       => array(
					'name'               => 'Portfolio',
					'singular_name'      => 'Portfolio Project',
					'add_new'            => 'Add Project',
					'add_new_item'       => 'Add New Portfolio Project',
					'edit_item'          => 'Edit Portfolio Project',
					'new_item'           => 'New Portfolio Project',
					'view_item'          => 'View Project',
					'search_items'       => 'Search Portfolio',
					'not_found'          => 'No portfolio projects found',
				),
				'public'       => true,
				'has_archive'  => false,
				'rewrite'      => array( 'slug' => 'work', 'with_front' => false ),
				'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
				'show_in_rest' => true,
				'menu_icon'    => 'dashicons-format-gallery',
				'show_in_menu' => 'divyam-studios',
			)
		);

		// Portfolio Categories
		register_taxonomy(
			'portfolio_category',
			array( 'divyam_portfolio' ),
			array(
				'labels'            => array(
					'name'          => 'Portfolio Categories',
					'singular_name' => 'Category',
					'add_new_item'  => 'Add New Category',
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'portfolio-category' ),
			)
		);

		// 3. Enquiries CPT (Admin Storage)
		register_post_type(
			'divyam_enquiry',
			array(
				'labels'          => array(
					'name'          => 'Enquiries',
					'singular_name' => 'Enquiry',
					'edit_item'     => 'View Enquiry',
					'search_items'  => 'Search Enquiries',
					'not_found'     => 'No enquiries yet',
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => 'divyam-studios',
				'supports'        => array( 'title' ),
				'capability_type' => 'post',
				'capabilities'    => array(
					'create_posts' => 'do_not_allow',
				),
				'map_meta_cap'    => true,
			)
		);
	}
}

Divyam_Post_Types::init();
