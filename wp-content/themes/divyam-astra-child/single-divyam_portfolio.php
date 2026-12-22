<?php
get_header();

while ( have_posts() ) :
	the_post();
	$pid        = get_the_ID();
	$client     = get_post_meta( $pid, '_divyam_client_name', true );
	$comp_date  = get_post_meta( $pid, '_divyam_completion_date', true );
	$video_url  = get_post_meta( $pid, '_divyam_video_url', true );
	$embed_url  = class_exists( 'Divyam_SEO_Performance' ) ? Divyam_SEO_Performance::get_video_embed_url( $video_url ) : '';
	$gallery    = get_post_meta( $pid, '_divyam_gallery_ids', true );
	$gal_ids    = array_filter( array_map( 'absint', explode( ',', (string) $gallery ) ) );
	$terms      = wp_get_post_terms( $pid, 'portfolio_category' );
	$cat_names  = ! is_wp_error( $terms ) ? wp_list_pluck( $terms, 'name' ) : array();
	?>
	<section class="ds-single-header">
		<div class="ds-container">
			<?php if ( ! empty( $cat_names ) ) : ?>
				<span class="ds-eyebrow"><?php echo esc_html( implode( ' · ', $cat_names ) ); ?></span>
			<?php endif; ?>
			<h1><?php the_title(); ?></h1>
			<div style="display:flex;flex-wrap:wrap;gap:16px;margin-top:14px;">
				<?php if ( $client ) : ?>
					<span class="ds-meta-pill">Client: <?php echo esc_html( $client ); ?></span>
				<?php endif; ?>
				<?php if ( $comp_date ) : ?>
					<span class="ds-meta-pill">Completed: <?php echo esc_html( date_i18n( 'F Y', strtotime( $comp_date ) ) ); ?></span>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="ds-single-section">
		<div class="ds-container">
			<?php if ( $embed_url ) : ?>
				<div class="ds-video-embed">
					<iframe src="<?php echo esc_url( $embed_url ); ?>" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen loading="lazy"></iframe>
				</div>
			<?php elseif ( has_post_thumbnail() ) : ?>
				<div style="margin-bottom:36px;border-radius:8px;overflow:hidden;border:1px solid #303030;">
					<?php the_post_thumbnail( 'full', array( 'style' => 'width:100%;max-height:540px;object-fit:cover;display:block;' ) ); ?>
				</div>
			<?php endif; ?>

			<div style="font-size:17px;line-height:1.8;color:#BBBBBB;margin-bottom:40px;">
				<?php the_content(); ?>
			</div>

			<?php if ( ! empty( $gal_ids ) ) : ?>
				<h2 style="margin-bottom:14px;">Project Stills &amp; Gallery</h2>
				<div class="ds-gallery-grid" style="margin-bottom:44px;">
					<?php foreach ( $gal_ids as $img_id ) : ?>
						<?php echo wp_get_attachment_image( $img_id, 'large', false, array( 'loading' => 'lazy' ) ); ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px;padding-top:24px;border-top:1px solid #303030;">
				<a href="<?php echo esc_url( home_url( '/portfolio/' ) ); ?>" class="ds-btn ds-btn-outline">&larr; Back to Portfolio</a>
				<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="ds-btn ds-btn-primary">Start a Similar Project</a>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
