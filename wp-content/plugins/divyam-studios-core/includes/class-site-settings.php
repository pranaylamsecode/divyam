<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Divyam_Site_Settings {

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_menus' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
	}

	public static function get_defaults() {
		return array(
			'company_tagline'   => 'Cinematic Storytelling & Brand Production',
			'company_intro'     => 'Divyam Studios is a full-service film, commercial, and visual production house crafting bold, cinema-grade stories for ambitious brands.',
			'about_story'       => 'Founded with a passion for visual excellence, Divyam Studios blends narrative cinema with strategic brand thinking. From high-concept commercials and corporate films to editorial photography and integrated brand campaigns, every frame is engineered to resonate.',
			'stat_years'        => '10+',
			'stat_projects'     => '250+',
			'stat_clients'      => '120+',
			'stat_awards'       => '18',
			'hero_eyebrow'      => 'DIVYAM STUDIOS — FILM & VISUAL PRODUCTION',
			'hero_heading'      => 'Crafting Cinema That Moves Brands Forward',
			'hero_subheading'   => 'Feature films, commercial advertisements, corporate narratives, and editorial photography produced with uncompromising craft.',
			'hero_cta_text'     => 'Explore Our Work',
			'hero_cta_url'      => '/portfolio/',
			'hero_sec_cta_text' => 'Start a Project',
			'hero_sec_cta_url'  => '/contact-us/',
			'hero_image_url'    => '',
			'intro_image_url'   => '',
			'showreel_videos'   => "https://www.youtube.com/watch?v=esCJmyp5w94\nhttps://www.youtube.com/watch?v=aqz-KE-bpKQ\nhttps://www.youtube.com/watch?v=LXb3EKWsInQ",
			'contact_email'     => 'hello@divyamstudios.com',
			'enquiry_email'     => 'hello@divyamstudios.com',
			'contact_phone'     => '+91 98765 43210',
			'contact_whatsapp'  => '+91 98765 43210',
			'contact_address'   => 'Studio 402, Film City Creative Hub, Mumbai, India',
			'working_hours'     => 'Mon – Sat: 9:30 AM – 7:00 PM',
			'map_embed_url'     => '',
			'social_instagram'  => 'https://instagram.com/',
			'social_youtube'    => 'https://youtube.com/',
			'social_vimeo'      => 'https://vimeo.com/',
			'social_linkedin'   => 'https://linkedin.com/',
			'social_facebook'   => '',
			'header_cta_text'   => 'Contact Us',
			'header_cta_url'    => '/contact-us/',
			'footer_copyright'  => '© ' . gmdate( 'Y' ) . ' Divyam Studios. All rights reserved.',
			'default_seo_title' => 'Divyam Studios | Cinematic Film, Commercial & Brand Production',
			'default_seo_desc'  => 'Divyam Studios is a premier film production, commercial advertisement, corporate film, and brand photography studio.',
		);
	}

	public static function get( $key ) {
		$defaults = self::get_defaults();
		$saved    = get_option( 'divyam_site_settings', array() );
		if ( isset( $saved[ $key ] ) && '' !== $saved[ $key ] ) {
			return $saved[ $key ];
		}
		return $defaults[ $key ] ?? '';
	}

	public static function register_menus() {
		add_menu_page(
			'Divyam Studios',
			'Divyam Studios',
			'manage_options',
			'divyam-studios',
			array( __CLASS__, 'render_settings_page' ),
			'dashicons-video-alt2',
			25
		);

		add_submenu_page(
			'divyam-studios',
			'Site Settings',
			'Site Settings',
			'manage_options',
			'divyam-studios',
			array( __CLASS__, 'render_settings_page' )
		);

		add_submenu_page(
			'divyam-studios',
			'Portfolio Categories',
			'Portfolio Categories',
			'manage_options',
			'edit-tags.php?taxonomy=portfolio_category&post_type=divyam_portfolio'
		);
	}

	public static function register_settings() {
		register_setting(
			'divyam_site_settings_group',
			'divyam_site_settings',
			array( __CLASS__, 'sanitize_settings' )
		);
	}

	public static function sanitize_settings( $input ) {
		$defaults = self::get_defaults();
		$clean    = array();
		foreach ( $defaults as $key => $default_val ) {
			if ( ! isset( $input[ $key ] ) ) {
				$clean[ $key ] = '';
				continue;
			}
			if ( strpos( $key, '_url' ) !== false || strpos( $key, 'social_' ) === 0 ) {
				$clean[ $key ] = esc_url_raw( $input[ $key ] );
			} elseif ( strpos( $key, '_email' ) !== false ) {
				$clean[ $key ] = sanitize_email( $input[ $key ] );
			} elseif ( in_array( $key, array( 'company_intro', 'about_story', 'hero_subheading', 'default_seo_desc', 'showreel_videos' ), true ) ) {
				$clean[ $key ] = sanitize_textarea_field( $input[ $key ] );
			} else {
				$clean[ $key ] = sanitize_text_field( $input[ $key ] );
			}
		}
		return $clean;
	}

	public static function render_settings_page() {
		$settings = wp_parse_args( get_option( 'divyam_site_settings', array() ), self::get_defaults() );
		?>
		<div class="wrap">
			<h1>Divyam Studios — Global Site Settings</h1>
			<p>Manage company information, Home banner content, contact details, social links, header/footer text, and default SEO settings dynamically.</p>
			<form method="post" action="options.php">
				<?php settings_fields( 'divyam_site_settings_group' ); ?>

				<h2>1. Home Banner Content</h2>
				<table class="form-table">
					<tr><th>Eyebrow Label</th><td><input type="text" name="divyam_site_settings[hero_eyebrow]" value="<?php echo esc_attr( $settings['hero_eyebrow'] ); ?>" class="large-text" /></td></tr>
					<tr><th>Main Banner Heading</th><td><input type="text" name="divyam_site_settings[hero_heading]" value="<?php echo esc_attr( $settings['hero_heading'] ); ?>" class="large-text" /></td></tr>
					<tr><th>Banner Subheading</th><td><textarea name="divyam_site_settings[hero_subheading]" rows="3" class="large-text"><?php echo esc_textarea( $settings['hero_subheading'] ); ?></textarea></td></tr>
					<tr><th>Banner Background Image</th><td>
						<input type="url" id="divyam_hero_image_url" name="divyam_site_settings[hero_image_url]" value="<?php echo esc_url( $settings['hero_image_url'] ); ?>" class="large-text" placeholder="Upload or paste WebP/JPG banner image URL" />
						<button type="button" class="button" id="divyam-hero-img-btn" style="margin-top:6px;">Choose Banner Image</button>
					</td></tr>
					<tr><th>Primary CTA Text / URL</th><td>
						<input type="text" name="divyam_site_settings[hero_cta_text]" value="<?php echo esc_attr( $settings['hero_cta_text'] ); ?>" class="regular-text" />
						<input type="text" name="divyam_site_settings[hero_cta_url]" value="<?php echo esc_attr( $settings['hero_cta_url'] ); ?>" class="regular-text" placeholder="/portfolio/" />
					</td></tr>
					<tr><th>Secondary CTA Text / URL</th><td>
						<input type="text" name="divyam_site_settings[hero_sec_cta_text]" value="<?php echo esc_attr( $settings['hero_sec_cta_text'] ); ?>" class="regular-text" />
						<input type="text" name="divyam_site_settings[hero_sec_cta_url]" value="<?php echo esc_attr( $settings['hero_sec_cta_url'] ); ?>" class="regular-text" placeholder="/contact-us/" />
					</td></tr>
					<tr><th>Home Intro Section Image</th><td>
						<input type="url" id="divyam_intro_image_url" name="divyam_site_settings[intro_image_url]" value="<?php echo esc_url( $settings['intro_image_url'] ); ?>" class="large-text" placeholder="Upload or paste WebP/JPG image for the right side of Introduction section" />
						<button type="button" class="button" id="divyam-intro-img-btn" style="margin-top:6px;">Choose Intro Image</button>
					</td></tr>
					<tr><th>Home Video Slider URLs</th><td>
						<textarea name="divyam_site_settings[showreel_videos]" rows="4" class="large-text" placeholder="One YouTube or Vimeo URL per line"><?php echo esc_textarea( $settings['showreel_videos'] ); ?></textarea>
						<p class="description">Add one YouTube or Vimeo URL per line to display in the Homepage Video Slider.</p>
					</td></tr>
				</table>

				<h2>2. Company Information &amp; Stats</h2>
				<table class="form-table">
					<tr><th>Company Tagline</th><td><input type="text" name="divyam_site_settings[company_tagline]" value="<?php echo esc_attr( $settings['company_tagline'] ); ?>" class="large-text" /></td></tr>
					<tr><th>Company Intro (Footer &amp; Summary)</th><td><textarea name="divyam_site_settings[company_intro]" rows="3" class="large-text"><?php echo esc_textarea( $settings['company_intro'] ); ?></textarea></td></tr>
					<tr><th>About Us Story</th><td><textarea name="divyam_site_settings[about_story]" rows="4" class="large-text"><?php echo esc_textarea( $settings['about_story'] ); ?></textarea></td></tr>
					<tr><th>Stats (Years / Projects / Clients / Awards)</th><td>
						<input type="text" name="divyam_site_settings[stat_years]" value="<?php echo esc_attr( $settings['stat_years'] ); ?>" style="width:90px;" placeholder="10+" />
						<input type="text" name="divyam_site_settings[stat_projects]" value="<?php echo esc_attr( $settings['stat_projects'] ); ?>" style="width:90px;" placeholder="250+" />
						<input type="text" name="divyam_site_settings[stat_clients]" value="<?php echo esc_attr( $settings['stat_clients'] ); ?>" style="width:90px;" placeholder="120+" />
						<input type="text" name="divyam_site_settings[stat_awards]" value="<?php echo esc_attr( $settings['stat_awards'] ); ?>" style="width:90px;" placeholder="18" />
					</td></tr>
				</table>

				<h2>3. Contact Details &amp; Enquiry Notification</h2>
				<table class="form-table">
					<tr><th>Public Contact Email</th><td><input type="email" name="divyam_site_settings[contact_email]" value="<?php echo esc_attr( $settings['contact_email'] ); ?>" class="regular-text" /></td></tr>
					<tr><th>Enquiry Notification Email</th><td><input type="email" name="divyam_site_settings[enquiry_email]" value="<?php echo esc_attr( $settings['enquiry_email'] ); ?>" class="regular-text" /></td></tr>
					<tr><th>Phone Number</th><td><input type="text" name="divyam_site_settings[contact_phone]" value="<?php echo esc_attr( $settings['contact_phone'] ); ?>" class="regular-text" /></td></tr>
					<tr><th>WhatsApp Number</th><td><input type="text" name="divyam_site_settings[contact_whatsapp]" value="<?php echo esc_attr( $settings['contact_whatsapp'] ); ?>" class="regular-text" /></td></tr>
					<tr><th>Studio Address</th><td><input type="text" name="divyam_site_settings[contact_address]" value="<?php echo esc_attr( $settings['contact_address'] ); ?>" class="large-text" /></td></tr>
					<tr><th>Working Hours</th><td><input type="text" name="divyam_site_settings[working_hours]" value="<?php echo esc_attr( $settings['working_hours'] ); ?>" class="regular-text" /></td></tr>
					<tr><th>Google Map Embed URL</th><td><input type="url" name="divyam_site_settings[map_embed_url]" value="<?php echo esc_url( $settings['map_embed_url'] ); ?>" class="large-text" /></td></tr>
				</table>

				<h2>4. Social Media Links</h2>
				<table class="form-table">
					<tr><th>Instagram URL</th><td><input type="url" name="divyam_site_settings[social_instagram]" value="<?php echo esc_url( $settings['social_instagram'] ); ?>" class="regular-text" /></td></tr>
					<tr><th>YouTube URL</th><td><input type="url" name="divyam_site_settings[social_youtube]" value="<?php echo esc_url( $settings['social_youtube'] ); ?>" class="regular-text" /></td></tr>
					<tr><th>Vimeo URL</th><td><input type="url" name="divyam_site_settings[social_vimeo]" value="<?php echo esc_url( $settings['social_vimeo'] ); ?>" class="regular-text" /></td></tr>
					<tr><th>LinkedIn URL</th><td><input type="url" name="divyam_site_settings[social_linkedin]" value="<?php echo esc_url( $settings['social_linkedin'] ); ?>" class="regular-text" /></td></tr>
					<tr><th>Facebook URL</th><td><input type="url" name="divyam_site_settings[social_facebook]" value="<?php echo esc_url( $settings['social_facebook'] ); ?>" class="regular-text" /></td></tr>
				</table>

				<h2>5. Header, Footer &amp; Default SEO</h2>
				<table class="form-table">
					<tr><th>Header Button Text / URL</th><td>
						<input type="text" name="divyam_site_settings[header_cta_text]" value="<?php echo esc_attr( $settings['header_cta_text'] ); ?>" class="regular-text" />
						<input type="text" name="divyam_site_settings[header_cta_url]" value="<?php echo esc_attr( $settings['header_cta_url'] ); ?>" class="regular-text" />
					</td></tr>
					<tr><th>Footer Copyright</th><td><input type="text" name="divyam_site_settings[footer_copyright]" value="<?php echo esc_attr( $settings['footer_copyright'] ); ?>" class="large-text" /></td></tr>
					<tr><th>Default Meta Title</th><td><input type="text" name="divyam_site_settings[default_seo_title]" value="<?php echo esc_attr( $settings['default_seo_title'] ); ?>" class="large-text" /></td></tr>
					<tr><th>Default Meta Description</th><td><textarea name="divyam_site_settings[default_seo_desc]" rows="3" class="large-text"><?php echo esc_textarea( $settings['default_seo_desc'] ); ?></textarea></td></tr>
				</table>

				<?php submit_button( 'Save Divyam Studios Settings' ); ?>
			</form>
		</div>
		<script>
		jQuery(function($){
			$('#divyam-hero-img-btn').on('click', function(e){
				e.preventDefault();
				var frame = wp.media({ title: 'Select Home Banner Image', button: { text: 'Use Image' }, multiple: false });
				frame.on('select', function(){
					var url = frame.state().get('selection').first().toJSON().url;
					$('#divyam_hero_image_url').val(url);
				});
				frame.open();
			});
			$('#divyam-intro-img-btn').on('click', function(e){
				e.preventDefault();
				var frame = wp.media({ title: 'Select Home Intro Image', button: { text: 'Use Image' }, multiple: false });
				frame.on('select', function(){
					var url = frame.state().get('selection').first().toJSON().url;
					$('#divyam_intro_image_url').val(url);
				});
				frame.open();
			});
		});
		</script>
		<?php
	}
}

Divyam_Site_Settings::init();
