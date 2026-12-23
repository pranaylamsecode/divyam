<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Divyam_Shortcodes {

	public static function init() {
		add_shortcode( 'divyam_hero', array( __CLASS__, 'render_hero' ) );
		add_shortcode( 'divyam_home_intro', array( __CLASS__, 'render_home_intro' ) );
		add_shortcode( 'divyam_video_slider', array( __CLASS__, 'render_video_slider' ) );
		add_shortcode( 'divyam_services', array( __CLASS__, 'render_services' ) );
		add_shortcode( 'divyam_portfolio', array( __CLASS__, 'render_portfolio' ) );
		add_shortcode( 'divyam_about_stats', array( __CLASS__, 'render_about_stats' ) );
		add_shortcode( 'divyam_contact_info', array( __CLASS__, 'render_contact_info' ) );
		add_shortcode( 'divyam_enquiry_form', array( __CLASS__, 'render_enquiry_form' ) );

		add_action( 'wp_ajax_divyam_submit_enquiry', array( __CLASS__, 'handle_enquiry_ajax' ) );
		add_action( 'wp_ajax_nopriv_divyam_submit_enquiry', array( __CLASS__, 'handle_enquiry_ajax' ) );
	}

	public static function render_hero( $atts ) {
		$atts = shortcode_atts(
			array(
				'eyebrow'     => Divyam_Site_Settings::get( 'hero_eyebrow' ),
				'heading'     => Divyam_Site_Settings::get( 'hero_heading' ),
				'subheading'  => Divyam_Site_Settings::get( 'hero_subheading' ),
				'cta_text'    => Divyam_Site_Settings::get( 'hero_cta_text' ),
				'cta_url'     => Divyam_Site_Settings::get( 'hero_cta_url' ),
				'sec_text'    => Divyam_Site_Settings::get( 'hero_sec_cta_text' ),
				'sec_url'     => Divyam_Site_Settings::get( 'hero_sec_cta_url' ),
				'image_url'   => Divyam_Site_Settings::get( 'hero_image_url' ),
			),
			$atts,
			'divyam_hero'
		);

		$bg_style = '';
		if ( ! empty( $atts['image_url'] ) ) {
			$bg_style = ' style="background-image: linear-gradient(135deg, rgba(8,8,8,0.88) 0%, rgba(17,17,17,0.72) 55%, rgba(8,8,8,0.92) 100%), url(\'' . esc_url( $atts['image_url'] ) . '\');"';
		}

		ob_start();
		?>
		<section class="ds-hero"<?php echo $bg_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<div class="ds-container ds-hero-inner">
				<?php if ( ! empty( $atts['eyebrow'] ) ) : ?>
					<span class="ds-eyebrow"><?php echo esc_html( $atts['eyebrow'] ); ?></span>
				<?php endif; ?>
				<h1 class="ds-hero-title"><?php echo esc_html( $atts['heading'] ); ?></h1>
				<?php if ( ! empty( $atts['subheading'] ) ) : ?>
					<p class="ds-hero-subtitle"><?php echo esc_html( $atts['subheading'] ); ?></p>
				<?php endif; ?>
				<div class="ds-hero-actions">
					<?php if ( ! empty( $atts['cta_text'] ) ) : ?>
						<a href="<?php echo esc_url( Divyam_SEO_Performance::resolve_url( $atts['cta_url'] ) ); ?>" class="ds-btn ds-btn-primary"><?php echo esc_html( $atts['cta_text'] ); ?></a>
					<?php endif; ?>
					<?php if ( ! empty( $atts['sec_text'] ) ) : ?>
						<a href="<?php echo esc_url( Divyam_SEO_Performance::resolve_url( $atts['sec_url'] ) ); ?>" class="ds-btn ds-btn-outline"><?php echo esc_html( $atts['sec_text'] ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
		return ob_get_clean();
	}

	public static function render_home_intro( $atts ) {
		$atts = shortcode_atts(
			array(
				'title'     => 'We Create Stories. We Build Brands.',
				'text'      => 'At Divyam Studio, we bring ideas to life through powerful visuals, compelling storytelling and creative filmmaking. We specialize in video advertising, film production, short films, branding and digital marketing, helping businesses connect with their audiences and create a lasting impression.',
				'image_url' => Divyam_Site_Settings::get( 'intro_image_url' ),
			),
			$atts,
			'divyam_home_intro'
		);

		ob_start();
		?>
		<div class="ds-intro-split">
			<div class="ds-intro-content">
				<span class="ds-eyebrow">INTRODUCTION</span>
				<h2 class="ds-section-title"><?php echo esc_html( $atts['title'] ); ?></h2>
				<p class="ds-lead-text" style="margin-bottom:24px;"><?php echo esc_html( $atts['text'] ); ?></p>
				<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="ds-btn ds-btn-outline">About Divyam Studios</a>
			</div>
			<div class="ds-intro-media">
				<?php if ( ! empty( $atts['image_url'] ) ) : ?>
					<img src="<?php echo esc_url( $atts['image_url'] ); ?>" alt="<?php echo esc_attr( $atts['title'] ); ?>" loading="lazy" decoding="async" />
				<?php else : ?>
					<div class="ds-intro-placeholder">
						<span>DIVYAM STUDIOS</span>
						<small>Upload an Intro Image in Divyam Studios &rarr; Site Settings</small>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	public static function render_video_slider( $atts ) {
		$atts = shortcode_atts(
			array(
				'videos' => Divyam_Site_Settings::get( 'showreel_videos' ),
			),
			$atts,
			'divyam_video_slider'
		);

		$lines  = array_filter( array_map( 'trim', preg_split( '/[\r\n,]+/', (string) $atts['videos'] ) ) );
		$embeds = array();
		foreach ( $lines as $url ) {
			$embed = Divyam_SEO_Performance::get_video_embed_url( $url );
			if ( $embed ) {
				$embeds[] = $embed;
			}
		}

		if ( empty( $embeds ) ) {
			return '<p class="ds-empty">No showreel videos configured yet.</p>';
		}

		ob_start();
		?>
		<div class="ds-video-slider" data-total="<?php echo esc_attr( count( $embeds ) ); ?>">
			<div class="ds-video-slides">
				<?php foreach ( $embeds as $idx => $embed_url ) : ?>
					<div class="ds-video-slide<?php echo 0 === $idx ? ' is-active' : ''; ?>" data-index="<?php echo esc_attr( $idx ); ?>">
						<iframe
							src="<?php echo 0 === $idx ? esc_url( $embed_url ) : ''; ?>"
							data-src="<?php echo esc_url( $embed_url ); ?>"
							title="Divyam Studios Showreel <?php echo esc_attr( $idx + 1 ); ?>"
							allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
							allowfullscreen
							loading="lazy"></iframe>
					</div>
				<?php endforeach; ?>
			</div>

			<?php if ( count( $embeds ) > 1 ) : ?>
				<div class="ds-slider-controls">
					<button type="button" class="ds-slider-btn ds-slider-prev" aria-label="Previous video">&larr; Prev</button>
					<div class="ds-slider-dots" role="tablist">
						<?php foreach ( $embeds as $idx => $unused ) : ?>
							<button type="button" class="ds-slider-dot<?php echo 0 === $idx ? ' is-active' : ''; ?>" data-index="<?php echo esc_attr( $idx ); ?>" aria-label="Video <?php echo esc_attr( $idx + 1 ); ?>"></button>
						<?php endforeach; ?>
					</div>
					<button type="button" class="ds-slider-btn ds-slider-next" aria-label="Next video">Next &rarr;</button>
				</div>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}

	public static function render_services( $atts ) {
		$atts = shortcode_atts(
			array(
				'limit'         => -1,
				'featured_only' => '0',
				'columns'       => '3',
			),
			$atts,
			'divyam_services'
		);

		$args = array(
			'post_type'      => 'divyam_service',
			'posts_per_page' => intval( $atts['limit'] ),
			'orderby'        => 'menu_order date',
			'order'          => 'ASC',
			'post_status'    => 'publish',
		);

		if ( '1' === $atts['featured_only'] ) {
			$args['meta_query'] = array(
				array(
					'key'   => '_divyam_service_featured',
					'value' => '1',
				),
			);
		}

		$query = new WP_Query( $args );
		if ( ! $query->have_posts() ) {
			return '<p class="ds-empty">No services published yet.</p>';
		}

		$cols = in_array( $atts['columns'], array( '2', '3', '4' ), true ) ? $atts['columns'] : '3';
		ob_start();
		?>
		<div class="ds-grid ds-grid-<?php echo esc_attr( $cols ); ?>">
			<?php
			while ( $query->have_posts() ) :
				$query->the_post();
				$pid      = get_the_ID();
				$icon     = get_post_meta( $pid, '_divyam_service_icon', true );
				$tagline  = get_post_meta( $pid, '_divyam_service_tagline', true );
				$timeline = get_post_meta( $pid, '_divyam_service_timeline', true );
				$excerpt  = get_the_excerpt();
				if ( empty( $excerpt ) || trim( $excerpt ) === trim( (string) $tagline ) ) {
					$excerpt = wp_trim_words( wp_strip_all_tags( get_the_content() ), 24 );
				}
				?>
				<article class="ds-card ds-service-card">
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="ds-card-media">
							<?php the_post_thumbnail( 'medium_large', array( 'class' => 'ds-card-img', 'loading' => 'lazy' ) ); ?>
						</div>
					<?php endif; ?>
					<div class="ds-card-body">
						<?php if ( $icon ) : ?>
							<span class="ds-card-badge"><?php echo esc_html( $icon ); ?></span>
						<?php endif; ?>
						<h3 class="ds-card-title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h3>
						<?php if ( $tagline ) : ?>
							<p class="ds-card-tagline"><?php echo esc_html( $tagline ); ?></p>
						<?php endif; ?>
						<p class="ds-card-text"><?php echo esc_html( $excerpt ); ?></p>
						<div class="ds-card-footer">
							<?php if ( $timeline ) : ?>
								<span class="ds-meta-pill"><?php echo esc_html( $timeline ); ?></span>
							<?php endif; ?>
							<a href="<?php the_permalink(); ?>" class="ds-link-arrow">View Service &rarr;</a>
						</div>
					</div>
				</article>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
		<?php
		return ob_get_clean();
	}

	public static function render_portfolio( $atts ) {
		$atts = shortcode_atts(
			array(
				'limit'       => -1,
				'show_filter' => '1',
				'columns'     => '3',
			),
			$atts,
			'divyam_portfolio'
		);

		$terms = get_terms(
			array(
				'taxonomy'   => 'portfolio_category',
				'hide_empty' => false,
			)
		);

		$query = new WP_Query(
			array(
				'post_type'      => 'divyam_portfolio',
				'posts_per_page' => intval( $atts['limit'] ),
				'orderby'        => 'date',
				'order'          => 'DESC',
				'post_status'    => 'publish',
			)
		);

		$cols = in_array( $atts['columns'], array( '2', '3', '4' ), true ) ? $atts['columns'] : '3';
		ob_start();
		?>
		<div class="ds-portfolio-module">
			<?php if ( '1' === $atts['show_filter'] && ! is_wp_error( $terms ) && ! empty( $terms ) ) : ?>
				<div class="ds-filter-bar" role="tablist" aria-label="Portfolio Categories">
					<button type="button" class="ds-filter-btn is-active" data-filter="all">All Projects</button>
					<?php foreach ( $terms as $term ) : ?>
						<button type="button" class="ds-filter-btn" data-filter="<?php echo esc_attr( $term->slug ); ?>">
							<?php echo esc_html( $term->name ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( $query->have_posts() ) : ?>
				<div class="ds-grid ds-grid-<?php echo esc_attr( $cols ); ?> ds-portfolio-grid">
					<?php
					while ( $query->have_posts() ) :
						$query->the_post();
						$pid        = get_the_ID();
						$client     = get_post_meta( $pid, '_divyam_client_name', true );
						$comp_date  = get_post_meta( $pid, '_divyam_completion_date', true );
						$video_url  = get_post_meta( $pid, '_divyam_video_url', true );
						$embed_url  = Divyam_SEO_Performance::get_video_embed_url( $video_url );
						$post_terms = wp_get_post_terms( $pid, 'portfolio_category' );
						$slugs      = ! is_wp_error( $post_terms ) ? wp_list_pluck( $post_terms, 'slug' ) : array();
						$names      = ! is_wp_error( $post_terms ) ? wp_list_pluck( $post_terms, 'name' ) : array();
						$excerpt    = get_the_excerpt() ?: wp_trim_words( wp_strip_all_tags( get_the_content() ), 18 );
						?>
						<article class="ds-card ds-portfolio-card" data-categories="<?php echo esc_attr( implode( ' ', $slugs ) ); ?>">
							<div class="ds-card-media ds-portfolio-media">
								<a href="<?php the_permalink(); ?>">
									<?php
									if ( has_post_thumbnail() ) {
										the_post_thumbnail( 'large', array( 'class' => 'ds-card-img', 'loading' => 'lazy' ) );
									} else {
										echo '<div class="ds-card-placeholder">Divyam Studios</div>';
									}
									?>
								</a>
								<?php if ( $embed_url ) : ?>
									<button type="button" class="ds-play-badge" data-video="<?php echo esc_url( $embed_url ); ?>" aria-label="Play project video">&#9654; Watch Film</button>
								<?php endif; ?>
							</div>
							<div class="ds-card-body">
								<?php if ( ! empty( $names ) ) : ?>
									<span class="ds-card-badge"><?php echo esc_html( implode( ' · ', $names ) ); ?></span>
								<?php endif; ?>
								<h3 class="ds-card-title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<?php if ( $client ) : ?>
									<p class="ds-card-meta">Client: <strong><?php echo esc_html( $client ); ?></strong><?php echo $comp_date ? ' &bull; ' . esc_html( date_i18n( 'M Y', strtotime( $comp_date ) ) ) : ''; ?></p>
								<?php endif; ?>
								<p class="ds-card-text"><?php echo esc_html( $excerpt ); ?></p>
								<div class="ds-card-footer">
									<a href="<?php the_permalink(); ?>" class="ds-link-arrow">View Project &rarr;</a>
								</div>
							</div>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			<?php else : ?>
				<p class="ds-empty">No portfolio projects found.</p>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}

	public static function render_about_stats() {
		$story    = Divyam_Site_Settings::get( 'about_story' );
		$years    = Divyam_Site_Settings::get( 'stat_years' );
		$projects = Divyam_Site_Settings::get( 'stat_projects' );
		$clients  = Divyam_Site_Settings::get( 'stat_clients' );
		$awards   = Divyam_Site_Settings::get( 'stat_awards' );

		ob_start();
		?>
		<div class="ds-about-stats-wrap">
			<p class="ds-lead-text"><?php echo esc_html( $story ); ?></p>
			<div class="ds-stats-grid">
				<div class="ds-stat-box"><span class="ds-stat-num"><?php echo esc_html( $years ); ?></span><span class="ds-stat-label">Years in Production</span></div>
				<div class="ds-stat-box"><span class="ds-stat-num"><?php echo esc_html( $projects ); ?></span><span class="ds-stat-label">Projects Delivered</span></div>
				<div class="ds-stat-box"><span class="ds-stat-num"><?php echo esc_html( $clients ); ?></span><span class="ds-stat-label">Brand Partners</span></div>
				<div class="ds-stat-box"><span class="ds-stat-num"><?php echo esc_html( $awards ); ?></span><span class="ds-stat-label">Industry Honours</span></div>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	public static function render_contact_info() {
		$email   = Divyam_Site_Settings::get( 'contact_email' );
		$phone   = Divyam_Site_Settings::get( 'contact_phone' );
		$address = Divyam_Site_Settings::get( 'contact_address' );
		$hours   = Divyam_Site_Settings::get( 'working_hours' );
		$map_url = Divyam_Site_Settings::get( 'map_embed_url' );

		$socials = array(
			'Instagram' => Divyam_Site_Settings::get( 'social_instagram' ),
			'YouTube'   => Divyam_Site_Settings::get( 'social_youtube' ),
			'Vimeo'     => Divyam_Site_Settings::get( 'social_vimeo' ),
			'LinkedIn'  => Divyam_Site_Settings::get( 'social_linkedin' ),
			'Facebook'  => Divyam_Site_Settings::get( 'social_facebook' ),
		);

		ob_start();
		?>
		<div class="ds-contact-info-card">
			<h3 class="ds-card-title">Studio Coordinates</h3>
			<ul class="ds-contact-list">
				<?php if ( $email ) : ?>
					<li><span>Email</span><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
				<?php endif; ?>
				<?php if ( $phone ) : ?>
					<li><span>Phone</span><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
				<?php endif; ?>
				<?php if ( $address ) : ?>
					<li><span>Studio</span><span><?php echo esc_html( $address ); ?></span></li>
				<?php endif; ?>
				<?php if ( $hours ) : ?>
					<li><span>Hours</span><span><?php echo esc_html( $hours ); ?></span></li>
				<?php endif; ?>
			</ul>
			<div class="ds-social-row">
				<?php foreach ( $socials as $label => $url ) : ?>
					<?php if ( ! empty( $url ) ) : ?>
						<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" class="ds-social-pill"><?php echo esc_html( $label ); ?></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
			<?php if ( ! empty( $map_url ) ) : ?>
				<div class="ds-map-wrap">
					<iframe src="<?php echo esc_url( $map_url ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
				</div>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}

	public static function render_enquiry_form() {
		$services = get_posts(
			array(
				'post_type'      => 'divyam_service',
				'posts_per_page' => -1,
				'orderby'        => 'menu_order title',
				'order'          => 'ASC',
				'post_status'    => 'publish',
			)
		);

		ob_start();
		?>
		<form class="ds-enquiry-form" id="divyam-enquiry-form" novalidate>
			<div class="ds-form-grid">
				<div class="ds-form-field">
					<label for="ds_full_name">Full Name *</label>
					<input type="text" id="ds_full_name" name="full_name" required placeholder="Your full name" />
				</div>
				<div class="ds-form-field">
					<label for="ds_company">Company Name</label>
					<input type="text" id="ds_company" name="company_name" placeholder="Brand or organisation" />
				</div>
				<div class="ds-form-field">
					<label for="ds_email">Email Address *</label>
					<input type="email" id="ds_email" name="email" required placeholder="you@company.com" />
				</div>
				<div class="ds-form-field">
					<label for="ds_phone">Phone Number *</label>
					<input type="tel" id="ds_phone" name="phone" required placeholder="+91 98765 43210" />
				</div>
				<div class="ds-form-field">
					<label for="ds_service">Required Service *</label>
					<select id="ds_service" name="service" required>
						<option value="">Select a service...</option>
						<?php foreach ( $services as $svc ) : ?>
							<option value="<?php echo esc_attr( $svc->post_title ); ?>"><?php echo esc_html( $svc->post_title ); ?></option>
						<?php endforeach; ?>
						<option value="Custom Production">Custom Production</option>
					</select>
				</div>
				<div class="ds-form-field">
					<label for="ds_budget">Estimated Budget</label>
					<select id="ds_budget" name="budget">
						<option value="">Select budget range...</option>
						<option value="Under ₹2,00,000">Under ₹2,00,000</option>
						<option value="₹2,00,000 – ₹5,00,000">₹2,00,000 – ₹5,00,000</option>
						<option value="₹5,00,000 – ₹15,00,000">₹5,00,000 – ₹15,00,000</option>
						<option value="₹15,00,000+">₹15,00,000+</option>
					</select>
				</div>
			</div>
			<div class="ds-form-field">
				<label for="ds_message">Project Description *</label>
				<textarea id="ds_message" name="description" rows="5" required placeholder="Tell us about your project vision, timeline, and deliverables..."></textarea>
			</div>

			<!-- Spam protection: honeypot + render timestamp -->
			<div class="ds-hp-wrap" aria-hidden="true">
				<label for="ds_website_url">Website</label>
				<input type="text" id="ds_website_url" name="website_url" tabindex="-1" autocomplete="off" />
			</div>
			<input type="hidden" name="form_ts" value="<?php echo esc_attr( time() ); ?>" />

			<div class="ds-form-actions">
				<button type="submit" class="ds-btn ds-btn-primary">Send Project Enquiry</button>
			</div>
			<div class="ds-form-feedback" role="status" aria-live="polite"></div>
		</form>
		<?php
		return ob_get_clean();
	}

	public static function handle_enquiry_ajax() {
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'divyam_enquiry_nonce' ) ) {
			wp_send_json_error( array( 'message' => 'Security verification failed. Please refresh and try again.' ), 403 );
		}

		// Honeypot check
		if ( ! empty( $_POST['website_url'] ) ) {
			wp_send_json_error( array( 'message' => 'Spam submission detected.' ), 400 );
		}

		// Time-trap check (must take >= 2 seconds)
		$form_ts = isset( $_POST['form_ts'] ) ? absint( $_POST['form_ts'] ) : 0;
		if ( $form_ts && ( time() - $form_ts ) < 2 ) {
			wp_send_json_error( array( 'message' => 'Please take a moment before submitting.' ), 400 );
		}

		$name    = sanitize_text_field( wp_unslash( $_POST['full_name'] ?? '' ) );
		$company = sanitize_text_field( wp_unslash( $_POST['company_name'] ?? '' ) );
		$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
		$phone   = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
		$service = sanitize_text_field( wp_unslash( $_POST['service'] ?? '' ) );
		$budget  = sanitize_text_field( wp_unslash( $_POST['budget'] ?? '' ) );
		$desc    = sanitize_textarea_field( wp_unslash( $_POST['description'] ?? '' ) );

		if ( empty( $name ) || ! is_email( $email ) || empty( $phone ) || empty( $service ) || empty( $desc ) ) {
			wp_send_json_error( array( 'message' => 'Please complete all required fields with a valid email address.' ), 400 );
		}

		$post_id = wp_insert_post(
			array(
				'post_type'   => 'divyam_enquiry',
				'post_title'  => $name . ( $company ? ' — ' . $company : '' ),
				'post_status' => 'publish',
			)
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			wp_send_json_error( array( 'message' => 'Could not save your enquiry. Please try again.' ), 500 );
		}

		update_post_meta( $post_id, '_divyam_enq_name', $name );
		update_post_meta( $post_id, '_divyam_enq_company', $company );
		update_post_meta( $post_id, '_divyam_enq_email', $email );
		update_post_meta( $post_id, '_divyam_enq_phone', $phone );
		update_post_meta( $post_id, '_divyam_enq_service', $service );
		update_post_meta( $post_id, '_divyam_enq_budget', $budget );
		update_post_meta( $post_id, '_divyam_enq_message', $desc );
		update_post_meta( $post_id, '_divyam_enq_status', 'new' );

		$to      = Divyam_Site_Settings::get( 'enquiry_email' ) ?: get_option( 'admin_email' );
		$subject = sprintf( '[Divyam Studios] New Enquiry from %s (%s)', $name, $service );
		$body    = sprintf(
			"New project enquiry received:\n\nFull Name: %s\nCompany: %s\nEmail: %s\nPhone: %s\nRequired Service: %s\nEstimated Budget: %s\n\nProject Description:\n%s\n\nView in Admin: %s",
			$name,
			$company ?: '—',
			$email,
			$phone,
			$service,
			$budget ?: '—',
			$desc,
			admin_url( 'post.php?post=' . $post_id . '&action=edit' )
		);
		$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );
		@wp_mail( $to, $subject, $body, $headers );

		wp_send_json_success( array( 'message' => 'Thank you! Your enquiry has been received. Our production team will contact you shortly.' ) );
	}
}

Divyam_Shortcodes::init();
