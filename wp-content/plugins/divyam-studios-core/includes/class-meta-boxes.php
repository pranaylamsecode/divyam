<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Divyam_Meta_Boxes {

	public static function init() {
		add_action( 'add_meta_boxes', array( __CLASS__, 'register_meta_boxes' ) );
		add_action( 'save_post', array( __CLASS__, 'save_meta_boxes' ) );
		add_filter( 'manage_divyam_enquiry_posts_columns', array( __CLASS__, 'enquiry_columns' ) );
		add_action( 'manage_divyam_enquiry_posts_custom_column', array( __CLASS__, 'enquiry_column_content' ), 10, 2 );
		add_filter( 'manage_divyam_portfolio_posts_columns', array( __CLASS__, 'portfolio_columns' ) );
		add_action( 'manage_divyam_portfolio_posts_custom_column', array( __CLASS__, 'portfolio_column_content' ), 10, 2 );
	}

	public static function register_meta_boxes() {
		add_meta_box(
			'divyam_service_details',
			'Service Details',
			array( __CLASS__, 'render_service_box' ),
			'divyam_service',
			'normal',
			'high'
		);

		add_meta_box(
			'divyam_portfolio_details',
			'Portfolio Project Details',
			array( __CLASS__, 'render_portfolio_box' ),
			'divyam_portfolio',
			'normal',
			'high'
		);

		add_meta_box(
			'divyam_seo_box',
			'SEO Settings (Meta Title & Description)',
			array( __CLASS__, 'render_seo_box' ),
			array( 'page', 'post', 'divyam_service', 'divyam_portfolio' ),
			'normal',
			'default'
		);

		add_meta_box(
			'divyam_enquiry_details',
			'Customer Enquiry Details',
			array( __CLASS__, 'render_enquiry_box' ),
			'divyam_enquiry',
			'normal',
			'high'
		);
	}

	public static function render_service_box( $post ) {
		wp_nonce_field( 'divyam_save_meta', 'divyam_meta_nonce' );
		$tagline      = get_post_meta( $post->ID, '_divyam_service_tagline', true );
		$icon         = get_post_meta( $post->ID, '_divyam_service_icon', true );
		$deliverables = get_post_meta( $post->ID, '_divyam_service_deliverables', true );
		$timeline     = get_post_meta( $post->ID, '_divyam_service_timeline', true );
		$featured     = get_post_meta( $post->ID, '_divyam_service_featured', true );
		?>
		<table class="form-table">
			<tr>
				<th><label for="divyam_service_tagline">Short Tagline</label></th>
				<td><input type="text" id="divyam_service_tagline" name="divyam_service_tagline" value="<?php echo esc_attr( $tagline ); ?>" class="large-text" placeholder="e.g. High-impact cinema & commercial production" /></td>
			</tr>
			<tr>
				<th><label for="divyam_service_icon">Badge / Icon Label</label></th>
				<td><input type="text" id="divyam_service_icon" name="divyam_service_icon" value="<?php echo esc_attr( $icon ); ?>" class="regular-text" placeholder="e.g. 01 or FILM" /></td>
			</tr>
			<tr>
				<th><label for="divyam_service_timeline">Typical Timeline / Starting Scope</label></th>
				<td><input type="text" id="divyam_service_timeline" name="divyam_service_timeline" value="<?php echo esc_attr( $timeline ); ?>" class="regular-text" placeholder="e.g. 2 - 4 Weeks" /></td>
			</tr>
			<tr>
				<th><label for="divyam_service_deliverables">Key Deliverables (one per line)</label></th>
				<td><textarea id="divyam_service_deliverables" name="divyam_service_deliverables" rows="5" class="large-text" placeholder="Concept & Scriptwriting&#10;4K / 6K Cinema Production&#10;Color Grading & Sound Design"><?php echo esc_textarea( $deliverables ); ?></textarea></td>
			</tr>
			<tr>
				<th>Featured on Home Page</th>
				<td><label><input type="checkbox" name="divyam_service_featured" value="1" <?php checked( $featured, '1' ); ?> /> Show in Home Services section</label></td>
			</tr>
		</table>
		<?php
	}

	public static function render_portfolio_box( $post ) {
		wp_nonce_field( 'divyam_save_meta', 'divyam_meta_nonce' );
		$client_name     = get_post_meta( $post->ID, '_divyam_client_name', true );
		$completion_date = get_post_meta( $post->ID, '_divyam_completion_date', true );
		$video_url       = get_post_meta( $post->ID, '_divyam_video_url', true );
		$gallery_ids     = get_post_meta( $post->ID, '_divyam_gallery_ids', true );
		$ids_array       = array_filter( array_map( 'absint', explode( ',', (string) $gallery_ids ) ) );
		?>
		<table class="form-table">
			<tr>
				<th><label for="divyam_client_name">Client Name</label></th>
				<td><input type="text" id="divyam_client_name" name="divyam_client_name" value="<?php echo esc_attr( $client_name ); ?>" class="regular-text" placeholder="e.g. Aurelia Luxury Watches" /></td>
			</tr>
			<tr>
				<th><label for="divyam_completion_date">Project Completion Date</label></th>
				<td><input type="date" id="divyam_completion_date" name="divyam_completion_date" value="<?php echo esc_attr( $completion_date ); ?>" /></td>
			</tr>
			<tr>
				<th><label for="divyam_video_url">Video URL (YouTube or Vimeo)</label></th>
				<td>
					<input type="url" id="divyam_video_url" name="divyam_video_url" value="<?php echo esc_url( $video_url ); ?>" class="large-text" placeholder="https://www.youtube.com/watch?v=... or https://vimeo.com/..." />
					<p class="description">Use YouTube or Vimeo links instead of uploading large video files directly to the server.</p>
				</td>
			</tr>
			<tr>
				<th><label>Image Gallery</label></th>
				<td>
					<input type="hidden" id="divyam_gallery_ids" name="divyam_gallery_ids" value="<?php echo esc_attr( $gallery_ids ); ?>" />
					<div id="divyam-gallery-preview" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:10px;">
						<?php
						foreach ( $ids_array as $img_id ) {
							$thumb = wp_get_attachment_image_url( $img_id, 'thumbnail' );
							if ( $thumb ) {
								echo '<div class="divyam-gal-item" data-id="' . esc_attr( $img_id ) . '" style="position:relative;"><img src="' . esc_url( $thumb ) . '" style="width:80px;height:80px;object-fit:cover;border-radius:4px;border:1px solid #ccc;" /><button type="button" class="button-link divyam-gal-remove" style="position:absolute;top:0;right:2px;color:#b32d2e;font-weight:bold;background:#fff;border-radius:50%;padding:0 4px;">&times;</button></div>';
							}
						}
						?>
					</div>
					<button type="button" class="button" id="divyam-gallery-add">Select / Add Gallery Images</button>
					<button type="button" class="button" id="divyam-gallery-clear">Clear Gallery</button>
				</td>
			</tr>
		</table>
		<script>
		jQuery(function($){
			var frame;
			$('#divyam-gallery-add').on('click', function(e){
				e.preventDefault();
				if (frame) { frame.open(); return; }
				frame = wp.media({
					title: 'Select Project Gallery Images',
					button: { text: 'Add to Gallery' },
					multiple: true
				});
				frame.on('select', function(){
					var selection = frame.state().get('selection');
					var current = $('#divyam_gallery_ids').val() ? $('#divyam_gallery_ids').val().split(',').filter(Boolean) : [];
					selection.each(function(att){
						var id = String(att.id);
						if (current.indexOf(id) === -1) {
							current.push(id);
							var url = att.attributes.sizes && att.attributes.sizes.thumbnail ? att.attributes.sizes.thumbnail.url : att.attributes.url;
							$('#divyam-gallery-preview').append('<div class="divyam-gal-item" data-id="'+id+'" style="position:relative;"><img src="'+url+'" style="width:80px;height:80px;object-fit:cover;border-radius:4px;border:1px solid #ccc;" /><button type="button" class="button-link divyam-gal-remove" style="position:absolute;top:0;right:2px;color:#b32d2e;font-weight:bold;background:#fff;border-radius:50%;padding:0 4px;">&times;</button></div>');
						}
					});
					$('#divyam_gallery_ids').val(current.join(','));
				});
				frame.open();
			});
			$(document).on('click', '.divyam-gal-remove', function(){
				var item = $(this).closest('.divyam-gal-item');
				var id = String(item.data('id'));
				item.remove();
				var current = $('#divyam_gallery_ids').val().split(',').filter(function(v){ return v && v !== id; });
				$('#divyam_gallery_ids').val(current.join(','));
			});
			$('#divyam-gallery-clear').on('click', function(){
				$('#divyam_gallery_ids').val('');
				$('#divyam-gallery-preview').empty();
			});
		});
		</script>
		<?php
	}

	public static function render_seo_box( $post ) {
		wp_nonce_field( 'divyam_save_meta', 'divyam_meta_nonce' );
		$seo_title = get_post_meta( $post->ID, '_divyam_seo_title', true );
		$seo_desc  = get_post_meta( $post->ID, '_divyam_seo_description', true );
		?>
		<table class="form-table">
			<tr>
				<th><label for="divyam_seo_title">Meta Title</label></th>
				<td><input type="text" id="divyam_seo_title" name="divyam_seo_title" value="<?php echo esc_attr( $seo_title ); ?>" class="large-text" placeholder="Leave blank to use default page title + site name" /></td>
			</tr>
			<tr>
				<th><label for="divyam_seo_description">Meta Description</label></th>
				<td><textarea id="divyam_seo_description" name="divyam_seo_description" rows="3" class="large-text" placeholder="Recommended 140-160 characters for search engines"><?php echo esc_textarea( $seo_desc ); ?></textarea></td>
			</tr>
		</table>
		<?php
	}

	public static function render_enquiry_box( $post ) {
		wp_nonce_field( 'divyam_save_meta', 'divyam_meta_nonce' );
		$fields = array(
			'Full Name'           => get_post_meta( $post->ID, '_divyam_enq_name', true ),
			'Company Name'        => get_post_meta( $post->ID, '_divyam_enq_company', true ),
			'Email Address'       => get_post_meta( $post->ID, '_divyam_enq_email', true ),
			'Phone Number'        => get_post_meta( $post->ID, '_divyam_enq_phone', true ),
			'Required Service'    => get_post_meta( $post->ID, '_divyam_enq_service', true ),
			'Estimated Budget'    => get_post_meta( $post->ID, '_divyam_enq_budget', true ),
			'Project Description' => get_post_meta( $post->ID, '_divyam_enq_message', true ),
		);
		$status = get_post_meta( $post->ID, '_divyam_enq_status', true ) ?: 'new';
		?>
		<table class="form-table">
			<?php foreach ( $fields as $label => $val ) : ?>
				<tr>
					<th><?php echo esc_html( $label ); ?></th>
					<td>
						<?php if ( 'Project Description' === $label ) : ?>
							<div style="background:#f9f9f9;padding:12px;border:1px solid #ddd;border-radius:4px;white-space:pre-wrap;"><?php echo esc_html( $val ); ?></div>
						<?php else : ?>
							<strong><?php echo esc_html( $val ?: '—' ); ?></strong>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
			<tr>
				<th><label for="divyam_enq_status">Enquiry Status</label></th>
				<td>
					<select id="divyam_enq_status" name="divyam_enq_status">
						<option value="new" <?php selected( $status, 'new' ); ?>>New</option>
						<option value="in_review" <?php selected( $status, 'in_review' ); ?>>In Review</option>
						<option value="contacted" <?php selected( $status, 'contacted' ); ?>>Contacted</option>
						<option value="archived" <?php selected( $status, 'archived' ); ?>>Archived</option>
					</select>
				</td>
			</tr>
		</table>
		<?php
	}

	public static function save_meta_boxes( $post_id ) {
		if ( ! isset( $_POST['divyam_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['divyam_meta_nonce'] ) ), 'divyam_save_meta' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$post_type = get_post_type( $post_id );

		if ( 'divyam_service' === $post_type ) {
			update_post_meta( $post_id, '_divyam_service_tagline', sanitize_text_field( wp_unslash( $_POST['divyam_service_tagline'] ?? '' ) ) );
			update_post_meta( $post_id, '_divyam_service_icon', sanitize_text_field( wp_unslash( $_POST['divyam_service_icon'] ?? '' ) ) );
			update_post_meta( $post_id, '_divyam_service_timeline', sanitize_text_field( wp_unslash( $_POST['divyam_service_timeline'] ?? '' ) ) );
			update_post_meta( $post_id, '_divyam_service_deliverables', sanitize_textarea_field( wp_unslash( $_POST['divyam_service_deliverables'] ?? '' ) ) );
			update_post_meta( $post_id, '_divyam_service_featured', isset( $_POST['divyam_service_featured'] ) ? '1' : '0' );
		}

		if ( 'divyam_portfolio' === $post_type ) {
			update_post_meta( $post_id, '_divyam_client_name', sanitize_text_field( wp_unslash( $_POST['divyam_client_name'] ?? '' ) ) );
			update_post_meta( $post_id, '_divyam_completion_date', sanitize_text_field( wp_unslash( $_POST['divyam_completion_date'] ?? '' ) ) );
			update_post_meta( $post_id, '_divyam_video_url', esc_url_raw( wp_unslash( $_POST['divyam_video_url'] ?? '' ) ) );
			$raw_ids = sanitize_text_field( wp_unslash( $_POST['divyam_gallery_ids'] ?? '' ) );
			$clean_ids = implode( ',', array_filter( array_map( 'absint', explode( ',', $raw_ids ) ) ) );
			update_post_meta( $post_id, '_divyam_gallery_ids', $clean_ids );
		}

		if ( in_array( $post_type, array( 'page', 'post', 'divyam_service', 'divyam_portfolio' ), true ) ) {
			update_post_meta( $post_id, '_divyam_seo_title', sanitize_text_field( wp_unslash( $_POST['divyam_seo_title'] ?? '' ) ) );
			update_post_meta( $post_id, '_divyam_seo_description', sanitize_textarea_field( wp_unslash( $_POST['divyam_seo_description'] ?? '' ) ) );
		}

		if ( 'divyam_enquiry' === $post_type && isset( $_POST['divyam_enq_status'] ) ) {
			update_post_meta( $post_id, '_divyam_enq_status', sanitize_text_field( wp_unslash( $_POST['divyam_enq_status'] ) ) );
		}
	}

	public static function enquiry_columns( $columns ) {
		return array(
			'cb'      => $columns['cb'],
			'title'   => 'Enquiry',
			'company' => 'Company',
			'contact' => 'Email & Phone',
			'service' => 'Service',
			'budget'  => 'Budget',
			'status'  => 'Status',
			'date'    => 'Submitted',
		);
	}

	public static function enquiry_column_content( $column, $post_id ) {
		switch ( $column ) {
			case 'company':
				echo esc_html( get_post_meta( $post_id, '_divyam_enq_company', true ) ?: '—' );
				break;
			case 'contact':
				echo esc_html( get_post_meta( $post_id, '_divyam_enq_email', true ) ) . '<br>' . esc_html( get_post_meta( $post_id, '_divyam_enq_phone', true ) );
				break;
			case 'service':
				echo esc_html( get_post_meta( $post_id, '_divyam_enq_service', true ) ?: '—' );
				break;
			case 'budget':
				echo esc_html( get_post_meta( $post_id, '_divyam_enq_budget', true ) ?: '—' );
				break;
			case 'status':
				$st = get_post_meta( $post_id, '_divyam_enq_status', true ) ?: 'new';
				echo '<span style="display:inline-block;padding:2px 8px;border-radius:4px;background:#F59E0B;color:#080808;font-weight:600;text-transform:uppercase;font-size:11px;">' . esc_html( str_replace( '_', ' ', $st ) ) . '</span>';
				break;
		}
	}

	public static function portfolio_columns( $columns ) {
		$new = array();
		foreach ( $columns as $k => $v ) {
			$new[ $k ] = $v;
			if ( 'title' === $k ) {
				$new['client'] = 'Client';
				$new['completion'] = 'Completed';
			}
		}
		return $new;
	}

	public static function portfolio_column_content( $column, $post_id ) {
		if ( 'client' === $column ) {
			echo esc_html( get_post_meta( $post_id, '_divyam_client_name', true ) ?: '—' );
		} elseif ( 'completion' === $column ) {
			echo esc_html( get_post_meta( $post_id, '_divyam_completion_date', true ) ?: '—' );
		}
	}
}

Divyam_Meta_Boxes::init();
