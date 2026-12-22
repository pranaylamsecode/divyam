<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Divyam_SEO_Performance {

	public static function init() {
		add_filter( 'pre_get_document_title', array( __CLASS__, 'filter_document_title' ), 20 );
		add_action( 'wp_head', array( __CLASS__, 'output_meta_tags' ), 2 );
		add_filter( 'wp_get_attachment_image_attributes', array( __CLASS__, 'add_lazy_loading' ), 10, 1 );
		add_action( 'send_headers', array( __CLASS__, 'add_security_headers' ) );
	}

	public static function resolve_url( $url ) {
		if ( empty( $url ) ) {
			return home_url( '/' );
		}
		if ( preg_match( '#^https?://#i', $url ) ) {
			return $url;
		}
		return home_url( '/' . ltrim( $url, '/' ) );
	}

	public static function get_video_embed_url( $url ) {
		if ( empty( $url ) ) {
			return '';
		}
		// YouTube
		if ( preg_match( '#(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/shorts/|youtube\.com/embed/)([A-Za-z0-9_-]{6,})#i', $url, $m ) ) {
			return 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0';
		}
		// Vimeo
		if ( preg_match( '#vimeo\.com/(?:video/)?([0-9]+)#i', $url, $m ) ) {
			return 'https://player.vimeo.com/video/' . $m[1];
		}
		return '';
	}

	public static function filter_document_title( $title ) {
		if ( is_singular() ) {
			$custom = get_post_meta( get_queried_object_id(), '_divyam_seo_title', true );
			if ( ! empty( $custom ) ) {
				return $custom;
			}
		}
		if ( is_front_page() ) {
			$default = Divyam_Site_Settings::get( 'default_seo_title' );
			if ( ! empty( $default ) ) {
				return $default;
			}
		}
		return $title;
	}

	public static function output_meta_tags() {
		$desc = '';
		$title = wp_get_document_title();
		$og_img = '';

		if ( is_singular() ) {
			$pid  = get_queried_object_id();
			$desc = get_post_meta( $pid, '_divyam_seo_description', true );
			if ( empty( $desc ) && has_excerpt( $pid ) ) {
				$desc = wp_strip_all_tags( get_the_excerpt( $pid ) );
			}
			if ( has_post_thumbnail( $pid ) ) {
				$og_img = get_the_post_thumbnail_url( $pid, 'large' );
			}
		}

		if ( empty( $desc ) ) {
			$desc = Divyam_Site_Settings::get( 'default_seo_desc' );
		}

		if ( ! empty( $desc ) ) {
			echo '<meta name="description" content="' . esc_attr( wp_trim_words( $desc, 30, '' ) ) . '">' . "\n";
			echo '<meta property="og:description" content="' . esc_attr( wp_trim_words( $desc, 30, '' ) ) . '">' . "\n";
		}
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
		echo '<meta property="og:type" content="website">' . "\n";
		if ( ! empty( $og_img ) ) {
			echo '<meta property="og:image" content="' . esc_url( $og_img ) . '">' . "\n";
		}
	}

	public static function add_lazy_loading( $attr ) {
		if ( empty( $attr['loading'] ) ) {
			$attr['loading'] = 'lazy';
		}
		$attr['decoding'] = 'async';
		return $attr;
	}

	public static function add_security_headers() {
		if ( ! headers_sent() ) {
			header( 'X-Content-Type-Options: nosniff' );
			header( 'X-Frame-Options: SAMEORIGIN' );
			header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		}
	}
}

Divyam_SEO_Performance::init();
