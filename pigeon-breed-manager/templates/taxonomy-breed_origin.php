<?php get_header(); ?>

<?php
$term       = get_queried_object();
$image_id   = get_term_meta( $term->term_id, 'pbm_origin_image', true );
$image_url  = $image_id ? wp_get_attachment_url( $image_id ) : '';
$map        = get_term_meta( $term->term_id, 'pbm_origin_map', true );
$region     = get_term_meta( $term->term_id, 'pbm_origin_region', true );
$extra_info = get_term_meta( $term->term_id, 'pbm_origin_extra_info', true );
?>

<div id="primary" class="pbm-frontend-wrapper pbm-taxonomy-wrapper container" style="direction: rtl;">
	<main id="main" class="site-main pbm-main">

		<header class="pbm-tax-header" style="border-right: 5px solid #2ecc71; padding: 15px; background: #f9f9f9; margin-bottom: 30px; border-radius: 4px;">
			<?php if ( $image_url ) : ?>
				<div class="pbm-tax-image" style="float: left; margin-right: 20px;">
					<img src="<?php echo esc_url( $image_url ); ?>" style="max-width: 120px; height: auto; border-radius: 5px;" />
				</div>
			<?php endif; ?>

			<h1 class="page-title pbm-title"><?php echo sprintf( __( 'خاستگاه: %s', 'pigeon-breed-manager' ), esc_html( $term->name ) ); ?></h1>
			<div class="pbm-tax-description">
				<?php echo category_description(); ?>
			</div>

			<div class="pbm-origin-geo-details" style="margin-top: 10px; font-size: 14px;">
				<?php if ( $map ) : ?><strong><?php _e( 'نقشه/کشور:', 'pigeon-breed-manager' ); ?></strong> <?php echo esc_html( $map ); ?> | <?php endif; ?>
				<?php if ( $region ) : ?><strong><?php _e( 'منطقه جغرافیایی:', 'pigeon-breed-manager' ); ?></strong> <?php echo esc_html( $region ); ?><?php endif; ?>
			</div>

			<?php if ( $extra_info ) : ?>
				<div class="pbm-tax-extra" style="margin-top: 10px; font-style: italic; color: #555;">
					<strong><?php _e( 'اطلاعات تاریخی خاستگاه:', 'pigeon-breed-manager' ); ?></strong> <?php echo esc_html( $extra_info ); ?>
				</div>
			<?php endif; ?>
			<div style="clear: both;"></div>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="pbm-breed-grid pbm-grid-container">
				<?php
				while ( have_posts() ) : the_post();
					echo PBM_Template_Loader::get_template_part( 'breed-card', array( 'post_id' => get_the_ID() ) );
				endwhile;
				?>
			</div>

			<!-- Pagination -->
			<div class="pbm-pagination">
				<?php
				echo paginate_links( array(
					'format'  => '?paged=%#%',
				) );
				?>
			</div>
		<?php else : ?>
			<p><?php _e( 'هیچ نژادی ثبت شده با این خاستگاه وجود ندارد.', 'pigeon-breed-manager' ); ?></p>
		<?php endif; ?>

	</main>
</div>

<?php get_footer(); ?>
