<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="ds-header" role="banner">
	<div class="ds-header-inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ds-brand">
			<?php
			if ( has_custom_logo() ) {
				$logo_id  = get_theme_mod( 'custom_logo' );
				$logo_url = wp_get_attachment_image_url( $logo_id, 'full' );
				if ( $logo_url ) {
					echo '<img src="' . esc_url( $logo_url ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" />';
				}
			} else {
				echo 'DIVYAM <span class="ds-brand-accent">STUDIOS</span>';
			}
			?>
		</a>

		<button type="button" class="ds-mobile-toggle" id="ds-mobile-toggle" aria-label="Toggle Menu" aria-expanded="false">&#9776;</button>

		<div class="ds-nav-wrap" id="ds-nav-wrap">
			<nav aria-label="Primary Navigation">
				<?php
				if ( has_nav_menu( 'divyam_primary' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'divyam_primary',
						'container'      => false,
						'menu_class'     => 'ds-nav-menu',
						'depth'          => 2,
					) );
				} else {
					echo '<ul class="ds-nav-menu"><li><a href="' . esc_url( home_url( '/' ) ) . '">Home</a></li><li><a href="' . esc_url( home_url( '/about-us/' ) ) . '">About Us</a></li><li><a href="' . esc_url( home_url( '/services/' ) ) . '">Services</a></li><li><a href="' . esc_url( home_url( '/portfolio/' ) ) . '">Portfolio</a></li></ul>';
				}
				?>
			</nav>
			<?php
			$cta_text = class_exists( 'Divyam_Site_Settings' ) ? Divyam_Site_Settings::get( 'header_cta_text' ) : 'Contact Us';
			$cta_url  = class_exists( 'Divyam_SEO_Performance' ) ? Divyam_SEO_Performance::resolve_url( Divyam_Site_Settings::get( 'header_cta_url' ) ) : home_url( '/contact-us/' );
			?>
			<a href="<?php echo esc_url( $cta_url ); ?>" class="ds-header-cta"><?php echo esc_html( $cta_text ); ?></a>
		</div>
	</div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function(){
	var btn = document.getElementById('ds-mobile-toggle');
	var nav = document.getElementById('ds-nav-wrap');
	if (btn && nav) {
		btn.addEventListener('click', function(){
			var open = nav.classList.toggle('is-open');
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}
});
</script>
<main id="content" class="site-content">
