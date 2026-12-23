<?php
/**
 * Plugin Name: Divyam Studios Core
 * Description: Dynamic Services, Portfolio, Enquiries, Site Settings, SEO, and Elementor-ready shortcodes for Divyam Studios.
 * Version: 1.0.0
 * Author: Divyam Studios
 * Text Domain: divyam-studios
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DIVYAM_CORE_VERSION', '1.0.2' );
define( 'DIVYAM_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'DIVYAM_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once DIVYAM_CORE_PATH . 'includes/class-post-types.php';
require_once DIVYAM_CORE_PATH . 'includes/class-meta-boxes.php';
require_once DIVYAM_CORE_PATH . 'includes/class-site-settings.php';
require_once DIVYAM_CORE_PATH . 'includes/class-shortcodes.php';
require_once DIVYAM_CORE_PATH . 'includes/class-seo-performance.php';

/**
 * Enqueue frontend assets.
 */
function divyam_core_enqueue_assets() {
	wp_enqueue_style(
		'divyam-google-fonts',
		'https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Poppins:wght@300;400;500;600&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'divyam-core-style',
		DIVYAM_CORE_URL . 'assets/css/divyam-core.css',
		array( 'divyam-google-fonts' ),
		DIVYAM_CORE_VERSION
	);

	wp_enqueue_script(
		'divyam-core-script',
		DIVYAM_CORE_URL . 'assets/js/divyam-core.js',
		array(),
		DIVYAM_CORE_VERSION,
		true
	);

	wp_localize_script(
		'divyam-core-script',
		'divyamCore',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'divyam_enquiry_nonce' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'divyam_core_enqueue_assets' );

/**
 * Enqueue media uploader on admin edit screens for Portfolio Gallery.
 */
function divyam_core_admin_assets( $hook ) {
	global $post_type;
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) && 'divyam_portfolio' === $post_type ) {
		wp_enqueue_media();
	}
	if ( strpos( $hook, 'divyam-studios' ) !== false || in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		wp_enqueue_media();
	}
}
add_action( 'admin_enqueue_scripts', 'divyam_core_admin_assets' );

/**
 * Activation: register CPTs, seed default portfolio categories, flush rewrites.
 */
function divyam_core_activate() {
	Divyam_Post_Types::register_all();

	$default_cats = array(
		'Films',
		'Advertisements',
		'Corporate Films',
		'Photography',
		'Brand Campaigns',
	);
	foreach ( $default_cats as $cat ) {
		if ( ! term_exists( $cat, 'portfolio_category' ) ) {
			wp_insert_term( $cat, 'portfolio_category' );
		}
	}

	if ( false === get_option( 'divyam_site_settings' ) ) {
		update_option( 'divyam_site_settings', Divyam_Site_Settings::get_defaults() );
	}

	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'divyam_core_activate' );

function divyam_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'divyam_core_deactivate' );
