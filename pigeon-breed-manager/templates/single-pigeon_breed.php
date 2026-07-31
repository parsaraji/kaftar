<?php get_header(); ?>

<div id="primary" class="pbm-frontend-wrapper pbm-single-wrapper container" style="direction: rtl;">
	<main id="main" class="site-main pbm-main">

		<?php
		while ( have_posts() ) : the_post();
			$post_id     = get_the_ID();
			$breed_color = get_post_meta( $post_id, 'pbm_breed_color', true );
			if ( ! $breed_color ) {
				$breed_color = '#0073aa';
			}
			?>

			<article id="post-<?php the_ID(); ?>" <?php post_class( 'pbm-single-breed' ); ?> style="--pbm-primary: <?php echo esc_attr( $breed_color ); ?>;">

				<header class="pbm-breed-header">
					<h1 class="pbm-breed-title"><?php the_title(); ?></h1>
					<?php
					$fa_name = get_post_meta( $post_id, 'pbm_fa_name', true );
					$en_name = get_post_meta( $post_id, 'pbm_en_name', true );
					if ( $fa_name || $en_name ) : ?>
						<div class="pbm-breed-subtitles">
							<?php if ( $fa_name ) : ?><span class="pbm-sub-fa"><?php echo esc_html( $fa_name ); ?></span><?php endif; ?>
							<?php if ( $en_name ) : ?><span class="pbm-sub-en">| <?php echo esc_html( $en_name ); ?></span><?php endif; ?>
						</div>
					<?php endif; ?>
				</header>

				<div class="pbm-breed-meta-badge-row">
					<!-- Taxonomies Links -->
					<?php
					$types = get_the_terms( $post_id, 'breed_type' );
					if ( $types && ! is_wp_error( $types ) ) {
						echo '<span class="pbm-badge-type"><i class="dashicons dashicons-tag"></i> ';
						foreach ( $types as $type ) {
							echo '<a href="' . esc_url( get_term_link( $type ) ) . '">' . esc_html( $type->name ) . '</a> ';
						}
						echo '</span>';
					}

					$origins = get_the_terms( $post_id, 'breed_origin' );
					if ( $origins && ! is_wp_error( $origins ) ) {
						echo '<span class="pbm-badge-origin"><i class="dashicons dashicons-admin-site"></i> ';
						foreach ( $origins as $origin ) {
							echo '<a href="' . esc_url( get_term_link( $origin ) ) . '">' . esc_html( $origin->name ) . '</a> ';
						}
						echo '</span>';
					}
					?>
				</div>

				<div class="pbm-single-body-grid">

					<!-- Left column: Main Content and tabs -->
					<div class="pbm-col-main">

						<!-- Featured Image -->
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="pbm-breed-featured-image">
								<?php the_post_thumbnail( 'large' ); ?>
							</div>
						<?php endif; ?>

						<!-- Content Description -->
						<div class="pbm-breed-description entry-content">
							<?php the_content(); ?>
						</div>

						<!-- Specs Tabs & Tables -->
						<div class="pbm-tabs-container">
							<div class="pbm-tabs-header">
								<button class="pbm-tab-btn active" data-tab="tab-specs"><?php _e( 'ویژگی‌های تخصصی', 'pigeon-breed-manager' ); ?></button>
								<button class="pbm-tab-btn" data-tab="tab-behavior"><?php _e( 'رفتار و ویژگی پرواز', 'pigeon-breed-manager' ); ?></button>
								<button class="pbm-tab-btn" data-tab="tab-care"><?php _e( 'نگهداری و سلامت', 'pigeon-breed-manager' ); ?></button>
							</div>

							<div class="pbm-tabs-content">

								<!-- Tab 1: Specs -->
								<div class="pbm-tab-pane active" id="tab-specs">
									<?php echo PBM_Template_Loader::get_template_part( 'breed-meta-table', array( 'post_id' => $post_id, 'group' => 'physical' ) ); ?>
								</div>

								<!-- Tab 2: Behavior -->
								<div class="pbm-tab-pane" id="tab-behavior">
									<?php echo PBM_Template_Loader::get_template_part( 'breed-meta-table', array( 'post_id' => $post_id, 'group' => 'behavioral' ) ); ?>
								</div>

								<!-- Tab 3: Care -->
								<div class="pbm-tab-pane" id="tab-care">
									<?php echo PBM_Template_Loader::get_template_part( 'breed-meta-table', array( 'post_id' => $post_id, 'group' => 'care' ) ); ?>
								</div>

							</div>
						</div>

						<!-- Infographic Score Bars -->
						<div class="pbm-infographic-section">
							<h3 class="pbm-section-title"><?php _e( 'رادار و نمودار اینفوگرافی نژاد', 'pigeon-breed-manager' ); ?></h3>
							<?php echo PBM_Template_Loader::get_template_part( 'breed-infographic', array( 'post_id' => $post_id ) ); ?>
						</div>

						<!-- Image Gallery -->
						<?php
						$gallery_ids = get_post_meta( $post_id, 'pbm_gallery_images', true );
						if ( $gallery_ids ) :
							$ids = explode( ',', $gallery_ids );
							?>
							<div class="pbm-gallery-section">
								<h3 class="pbm-section-title"><?php _e( 'آلبوم تصاویر نژاد', 'pigeon-breed-manager' ); ?></h3>
								<div class="pbm-gallery-grid">
									<?php
									foreach ( $ids as $id ) {
										$url = wp_get_attachment_url( trim( $id ) );
										if ( $url ) {
											echo '<div class="pbm-gallery-item"><a href="' . esc_url( $url ) . '" target="_blank"><img src="' . esc_url( $url ) . '" alt="" /></a></div>';
										}
									}
									?>
								</div>
							</div>
						<?php endif; ?>

						<!-- Introduction Video -->
						<?php
						$video_url = get_post_meta( $post_id, 'pbm_video_url', true );
						if ( $video_url ) : ?>
							<div class="pbm-video-section">
								<h3 class="pbm-section-title"><?php _e( 'فیلم و ویدیوی معرفی نژاد', 'pigeon-breed-manager' ); ?></h3>
								<div class="pbm-video-wrapper">
									<iframe src="<?php echo esc_url( $video_url ); ?>" frameborder="0" allowfullscreen style="width:100%; height:350px;"></iframe>
								</div>
							</div>
						<?php endif; ?>

						<!-- Downloadable PDF Brochure -->
						<?php
						$pdf_id = get_post_meta( $post_id, 'pbm_pdf_file', true );
						if ( $pdf_id ) :
							$pdf_url = wp_get_attachment_url( $pdf_id );
							if ( $pdf_url ) :
								?>
								<div class="pbm-pdf-section" style="margin-top: 25px;">
									<a href="<?php echo esc_url( $pdf_url ); ?>" class="pbm-download-btn" target="_blank" download>
										<i class="dashicons dashicons-pdf"></i> <?php _e( 'دانلود بروشور و راهنمای PDF این نژاد کبوتر', 'pigeon-breed-manager' ); ?>
									</a>
								</div>
								<?php
							endif;
						endif; ?>

						<!-- Related/Similar Breeds -->
						<div class="pbm-related-breeds-section">
							<h3 class="pbm-section-title"><?php _e( 'نژادهای کبوتر مشابه و مرتبط', 'pigeon-breed-manager' ); ?></h3>
							<div class="pbm-related-grid pbm-grid-container">
								<?php
								$related_args = array(
									'post_type'      => 'pigeon_breed',
									'posts_per_page' => 3,
									'post__not_in'   => array( $post_id ),
								);

								// Fetch similar based on taxonomy
								if ( $types ) {
									$related_args['tax_query'] = array(
										array(
											'taxonomy' => 'breed_type',
											'field'    => 'term_id',
											'terms'    => $types[0]->term_id,
										),
									);
								}

								$related_query = new WP_Query( $related_args );
								if ( $related_query->have_posts() ) {
									while ( $related_query->have_posts() ) {
										$related_query->the_post();
										echo PBM_Template_Loader::get_template_part( 'breed-card', array( 'post_id' => get_the_ID() ) );
									}
									wp_reset_postdata();
								} else {
									echo '<p class="description">' . __( 'نژاد مشابهی پیدا نشد.', 'pigeon-breed-manager' ) . '</p>';
								}
								?>
							</div>
						</div>

					</div>

					<!-- Right column: Sidebar summary info box -->
					<div class="pbm-col-sidebar">
						<div class="pbm-sidebar-box pbm-meta-table-summary">
							<h3><?php _e( 'شناسنامه کبوتر', 'pigeon-breed-manager' ); ?></h3>
							<ul>
								<li><strong><?php _e( 'نام علمی:', 'pigeon-breed-manager' ); ?></strong> <?php echo esc_html( get_post_meta( $post_id, 'pbm_scientific_name', true ) ); ?></li>
								<li><strong><?php _e( 'قدمت تقریبی:', 'pigeon-breed-manager' ); ?></strong> <?php echo esc_html( get_post_meta( $post_id, 'pbm_history_age', true ) ); ?></li>
								<li><strong><?php _e( 'کمیابی:', 'pigeon-breed-manager' ); ?></strong>
									<?php
									$rarity_val = get_post_meta( $post_id, 'pbm_rarity', true );
									if ( $rarity_val === 'common' ) { _e( 'رایج', 'pigeon-breed-manager' ); }
									elseif ( $rarity_val === 'semi-rare' ) { _e( 'نیمه‌کمیاب', 'pigeon-breed-manager' ); }
									elseif ( $rarity_val === 'rare' ) { _e( 'کمیاب', 'pigeon-breed-manager' ); }
									elseif ( $rarity_val === 'very-rare' ) { _e( 'بسیار کمیاب', 'pigeon-breed-manager' ); }
									?>
								</li>
								<li><strong><?php _e( 'کاربرد اصلی:', 'pigeon-breed-manager' ); ?></strong>
									<?php
									$use_val = get_post_meta( $post_id, 'pbm_main_use', true );
									if ( $use_val === 'ornamental' ) { _e( 'زینتی', 'pigeon-breed-manager' ); }
									elseif ( $use_val === 'flying' ) { _e( 'پروازی', 'pigeon-breed-manager' ); }
									elseif ( $use_val === 'racing' ) { _e( 'مسابقه‌ای', 'pigeon-breed-manager' ); }
									elseif ( $use_val === 'meat' ) { _e( 'گوشتی', 'pigeon-breed-manager' ); }
									elseif ( $use_val === 'show' ) { _e( 'نمایشی', 'pigeon-breed-manager' ); }
									elseif ( $use_val === 'hybrid' ) { _e( 'ترکیبی', 'pigeon-breed-manager' ); }
									?>
								</li>
								<li><strong><?php _e( 'اندازه بدن:', 'pigeon-breed-manager' ); ?></strong> <?php echo esc_html( get_post_meta( $post_id, 'pbm_body_size', true ) ); ?></li>
								<li><strong><?php _e( 'وزن تقریبی:', 'pigeon-breed-manager' ); ?></strong> <?php echo esc_html( get_post_meta( $post_id, 'pbm_body_weight', true ) ); ?> <?php echo esc_html( PBM_Settings::get_option( 'weight_unit', 'گرم' ) ); ?></li>
							</ul>

							<!-- Share buttons -->
							<div class="pbm-share-box" style="margin-top:20px; border-top:1px solid #ddd; padding-top:15px; text-align:center;">
								<h4><?php _e( 'اشتراک‌گذاری نژاد', 'pigeon-breed-manager' ); ?></h4>
								<?php
								$share_text = get_post_meta( $post_id, 'pbm_share_text', true );
								if ( ! $share_text ) {
									$share_text = get_the_title();
								}
								$share_url = get_permalink();
								?>
								<div class="pbm-share-links">
									<a href="https://telegram.me/share/url?url=<?php echo urlencode( $share_url ); ?>&text=<?php echo urlencode( $share_text ); ?>" class="pbm-btn-telegram" target="_blank">تلگرام</a>
									<a href="https://api.whatsapp.com/send?text=<?php echo urlencode( $share_text . ' ' . $share_url ); ?>" class="pbm-btn-whatsapp" target="_blank">واتساپ</a>
								</div>
							</div>
						</div>
					</div>

				</div>

			</article>

		<?php
		endwhile; // End of the loop.
		?>

	</main>
</div>

<?php get_footer(); ?>
