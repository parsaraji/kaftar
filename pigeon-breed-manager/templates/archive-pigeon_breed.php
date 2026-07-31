<?php get_header(); ?>

<div id="primary" class="pbm-frontend-wrapper pbm-archive-wrapper container" style="direction: rtl;">
	<main id="main" class="site-main pbm-main">

		<header class="page-header pbm-archive-header">
			<h1 class="page-title pbm-title"><?php _e( 'نژادهای کبوتر', 'pigeon-breed-manager' ); ?></h1>
			<p class="pbm-archive-description">
				<?php _e( 'لیست و اطلس کامل اطلاعات، مشخصات و راهنمای کامل نگهداری نژادهای مختلف کبوتر.', 'pigeon-breed-manager' ); ?>
			</p>
		</header>

		<!-- Filters & Search Form -->
		<div class="pbm-filters-container">
			<form method="get" action="" class="pbm-archive-filter-form">
				<div class="pbm-filter-row">
					<div class="pbm-filter-col pbm-search-col">
						<input type="text" name="pbm_search" value="<?php echo isset( $_GET['pbm_search'] ) ? esc_attr( $_GET['pbm_search'] ) : ''; ?>" placeholder="<?php _e( 'جستجوی نژاد کبوتر...', 'pigeon-breed-manager' ); ?>" class="pbm-input-search">
					</div>

					<div class="pbm-filter-col">
						<select name="pbm_type" class="pbm-select-filter">
							<option value=""><?php _e( 'همه نوع نژادها', 'pigeon-breed-manager' ); ?></option>
							<?php
							$types = get_terms( array( 'taxonomy' => 'breed_type', 'hide_empty' => false ) );
							foreach ( $types as $type ) {
								$selected = ( isset( $_GET['pbm_type'] ) && $_GET['pbm_type'] === $type->slug ) ? 'selected' : '';
								echo '<option value="' . esc_attr( $type->slug ) . '" ' . $selected . '>' . esc_html( $type->name ) . '</option>';
							}
							?>
						</select>
					</div>

					<div class="pbm-filter-col">
						<select name="pbm_origin" class="pbm-select-filter">
							<option value=""><?php _e( 'همه خاستگاه‌ها', 'pigeon-breed-manager' ); ?></option>
							<?php
							$origins = get_terms( array( 'taxonomy' => 'breed_origin', 'hide_empty' => false ) );
							foreach ( $origins as $origin ) {
								$selected = ( isset( $_GET['pbm_origin'] ) && $_GET['pbm_origin'] === $origin->slug ) ? 'selected' : '';
								echo '<option value="' . esc_attr( $origin->slug ) . '" ' . $selected . '>' . esc_html( $origin->name ) . '</option>';
							}
							?>
						</select>
					</div>

					<div class="pbm-filter-col">
						<select name="pbm_order" class="pbm-select-filter">
							<option value="date" <?php selected( isset( $_GET['pbm_order'] ) ? $_GET['pbm_order'] : '', 'date' ); ?>><?php _e( 'جدیدترین‌ها', 'pigeon-breed-manager' ); ?></option>
							<option value="title" <?php selected( isset( $_GET['pbm_order'] ) ? $_GET['pbm_order'] : '', 'title' ); ?>><?php _e( 'ترتیب الفبا', 'pigeon-breed-manager' ); ?></option>
							<option value="beauty" <?php selected( isset( $_GET['pbm_order'] ) ? $_GET['pbm_order'] : '', 'beauty' ); ?>><?php _e( 'بالاترین امتیاز زیبایی', 'pigeon-breed-manager' ); ?></option>
						</select>
					</div>

					<div class="pbm-filter-col pbm-btn-col">
						<button type="submit" class="pbm-button-filter"><?php _e( 'اعمال فیلتر', 'pigeon-breed-manager' ); ?></button>
					</div>
				</div>
			</form>
		</div>

		<?php
		// Build Query with filters
		$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
		$args = array(
			'post_type'      => 'pigeon_breed',
			'posts_per_page' => PBM_Settings::get_option( 'posts_per_page', 12 ),
			'paged'          => $paged,
		);

		// Handle Filters
		$meta_query = array();
		$tax_query  = array();

		if ( ! empty( $_GET['pbm_search'] ) ) {
			$args['s'] = sanitize_text_field( $_GET['pbm_search'] );
		}

		if ( ! empty( $_GET['pbm_type'] ) ) {
			$tax_query[] = array(
				'taxonomy' => 'breed_type',
				'field'    => 'slug',
				'terms'    => sanitize_text_field( $_GET['pbm_type'] ),
			);
		}

		if ( ! empty( $_GET['pbm_origin'] ) ) {
			$tax_query[] = array(
				'taxonomy' => 'breed_origin',
				'field'    => 'slug',
				'terms'    => sanitize_text_field( $_GET['pbm_origin'] ),
			);
		}

		if ( count( $tax_query ) > 1 ) {
			$tax_query['relation'] = 'AND';
		}

		if ( ! empty( $tax_query ) ) {
			$args['tax_query'] = $tax_query;
		}

		// Handle Ordering
		if ( isset( $_GET['pbm_order'] ) ) {
			$order = sanitize_text_field( $_GET['pbm_order'] );
			if ( $order === 'title' ) {
				$args['orderby'] = 'title';
				$args['order']   = 'ASC';
			} elseif ( $order === 'beauty' ) {
				$args['meta_key'] = 'pbm_score_beauty';
				$args['orderby']  = 'meta_value_num';
				$args['order']    = 'DESC';
			} else {
				$args['orderby'] = 'date';
				$args['order']   = 'DESC';
			}
		}

		$query = new WP_Query( $args );

		if ( $query->have_posts() ) :
			$layout = PBM_Settings::get_option( 'default_layout', 'grid' );
			echo '<div class="pbm-breed-' . esc_attr( $layout ) . ' pbm-grid-container">';

			while ( $query->have_posts() ) : $query->the_post();
				echo PBM_Template_Loader::get_template_part( 'breed-card', array( 'post_id' => get_the_ID() ) );
			endwhile;

			echo '</div>';

			// Pagination
			echo '<div class="pbm-pagination">';
			echo paginate_links( array(
				'total'   => $query->max_num_pages,
				'current' => $paged,
				'format'  => '?paged=%#%',
			) );
			echo '</div>';

			wp_reset_postdata();

		else :
			echo '<div class="pbm-not-found">' . __( 'هیچ نژادی متناسب با فیلترهای انتخابی شما پیدا نشد.', 'pigeon-breed-manager' ) . '</div>';
		endif;
		?>

	</main>
</div>

<?php get_footer(); ?>
