<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$intro     = class_exists( 'Divyam_Site_Settings' ) ? Divyam_Site_Settings::get( 'company_intro' ) : '';
$email     = class_exists( 'Divyam_Site_Settings' ) ? Divyam_Site_Settings::get( 'contact_email' ) : '';
$phone     = class_exists( 'Divyam_Site_Settings' ) ? Divyam_Site_Settings::get( 'contact_phone' ) : '';
$address   = class_exists( 'Divyam_Site_Settings' ) ? Divyam_Site_Settings::get( 'contact_address' ) : '';
$copyright = class_exists( 'Divyam_Site_Settings' ) ? Divyam_Site_Settings::get( 'footer_copyright' ) : '© Divyam Studios';

$services = get_posts( array(
	'post_type'      => 'divyam_service',
	'posts_per_page' => 6,
	'orderby'        => 'menu_order title',
	'order'          => 'ASC',
	'post_status'    => 'publish',
) );

$socials = class_exists( 'Divyam_Site_Settings' ) ? array(
	'Instagram' => Divyam_Site_Settings::get( 'social_instagram' ),
	'YouTube'   => Divyam_Site_Settings::get( 'social_youtube' ),
	'Vimeo'     => Divyam_Site_Settings::get( 'social_vimeo' ),
	'LinkedIn'  => Divyam_Site_Settings::get( 'social_linkedin' ),
	'Facebook'  => Divyam_Site_Settings::get( 'social_facebook' ),
) : array();
?>
</main>

<footer class="ds-footer" role="contentinfo">
	<div class="ds-footer-grid">
		<div>
			<div class="ds-brand" style="margin-bottom:14px;">DIVYAM <span class="ds-brand-accent">STUDIOS</span></div>
			<p style="margin:0;font-size:15px;line-height:1.7;"><?php echo esc_html( $intro ); ?></p>
		</div>

		<div>
			<h4 class="ds-footer-heading">Quick Links</h4>
			<?php
			if ( has_nav_menu( 'divyam_footer_quick' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'divyam_footer_quick',
					'container'      => false,
					'menu_class'     => 'ds-footer-links',
					'depth'          => 1,
				) );
			} else {
				?>
				<ul class="ds-footer-links">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
					<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>">Services</a></li>
					<li><a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>">Portfolio</a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us</a></li>
				</ul>
				<?php
			}
			?>
		</div>

		<div>
			<h4 class="ds-footer-heading">Services</h4>
			<ul class="ds-footer-links">
				<?php foreach ( $services as $svc ) : ?>
					<li><a href="<?php echo esc_url( get_permalink( $svc->ID ) ); ?>"><?php echo esc_html( $svc->post_title ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div>
			<h4 class="ds-footer-heading">Contact</h4>
			<ul class="ds-footer-links">
				<?php if ( $email ) : ?>
					<li><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
				<?php endif; ?>
				<?php if ( $phone ) : ?>
					<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
				<?php endif; ?>
				<?php if ( $address ) : ?>
					<li><?php echo esc_html( $address ); ?></li>
				<?php endif; ?>
			</ul>
			<div class="ds-social-row" style="margin-top:16px;">
				<?php foreach ( $socials as $label => $url ) : ?>
					<?php if ( ! empty( $url ) ) : ?>
						<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" class="ds-social-pill"><?php echo esc_html( $label ); ?></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<div class="ds-footer-bottom">
		<span><?php echo esc_html( $copyright ); ?></span>
		<span>Crafted for Divyam Studios</span>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
