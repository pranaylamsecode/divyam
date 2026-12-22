<?php
get_header();

while ( have_posts() ) :
	the_post();
	$pid          = get_the_ID();
	$icon         = get_post_meta( $pid, '_divyam_service_icon', true );
	$tagline      = get_post_meta( $pid, '_divyam_service_tagline', true );
	$timeline     = get_post_meta( $pid, '_divyam_service_timeline', true );
	$deliverables = get_post_meta( $pid, '_divyam_service_deliverables', true );
	$del_lines    = array_filter( array_map( 'trim', explode( "\n", (string) $deliverables ) ) );
	?>
	<section class="ds-single-header">
		<div class="ds-container">
			<span class="ds-eyebrow"><?php echo esc_html( $icon ? $icon . ' — SERVICE' : 'DIVYAM STUDIOS SERVICE' ); ?></span>
			<h1><?php the_title(); ?></h1>
			<?php if ( $tagline ) : ?>
				<p class="ds-hero-subtitle" style="margin-bottom:20px;"><?php echo esc_html( $tagline ); ?></p>
			<?php endif; ?>
			<?php if ( $timeline ) : ?>
				<span class="ds-meta-pill">Typical Timeline: <?php echo esc_html( $timeline ); ?></span>
			<?php endif; ?>
		</div>
	</section>

	<section class="ds-single-section">
		<div class="ds-container">
			<?php if ( has_post_thumbnail() ) : ?>
				<div style="margin-bottom:36px;border-radius:8px;overflow:hidden;border:1px solid #303030;">
					<?php the_post_thumbnail( 'full', array( 'style' => 'width:100%;max-height:480px;object-fit:cover;display:block;' ) ); ?>
				</div>
			<?php endif; ?>

			<div style="font-size:17px;line-height:1.8;color:#BBBBBB;margin-bottom:44px;">
				<?php the_content(); ?>
			</div>

			<?php if ( ! empty( $del_lines ) ) : ?>
				<h2 style="margin-bottom:22px;">Key Deliverables</h2>
				<ul class="ds-deliverables-list" style="margin-bottom:44px;">
					<?php foreach ( $del_lines as $line ) : ?>
						<li><?php echo esc_html( $line ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<div style="background:#151515;border:1px solid #303030;border-radius:8px;padding:32px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:20px;">
				<div>
					<h3 style="margin-bottom:6px;">Ready to produce your <?php the_title(); ?> project?</h3>
					<p style="margin:0;">Share your brief and our creative producers will respond within 24 hours.</p>
				</div>
				<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="ds-btn ds-btn-primary">Request a Quote</a>
			</div>
		</div>
	</section>

	<section class="ds-single-alt">
		<div class="ds-container">
			<h2 style="margin-bottom:28px;">Explore Other Services</h2>
			<?php echo do_shortcode( '[divyam_services limit="3"]' ); ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
