<?php
/**
 * Implement Custom Shortcodes
 *
 * @package PigeonBreedManager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PBM_Shortcodes {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_shortcode( 'pigeon_breeds', array( $this, 'shortcode_pigeon_breeds' ) );
		add_shortcode( 'pigeon_breed_search', array( $this, 'shortcode_breed_search' ) );
		add_shortcode( 'pigeon_breed_card', array( $this, 'shortcode_breed_card' ) );
		add_shortcode( 'pigeon_breed_info', array( $this, 'shortcode_breed_info' ) );
		add_shortcode( 'pigeon_breed_types', array( $this, 'shortcode_breed_types' ) );
		add_shortcode( 'pigeon_breed_origins', array( $this, 'shortcode_breed_origins' ) );
	}

	/**
	 * [pigeon_breeds] - List/Grid of breeds
	 */
	public function shortcode_pigeon_breeds( $atts ) {
		$args = shortcode_atts( array(
			'count'  => 12,
			'type'   => '',
			'origin' => '',
			'layout' => 'grid', // grid, list, card
		), $atts );

		$query_args = array(
			'post_type'      => 'pigeon_breed',
			'posts_per_page' => intval( $args['count'] ),
			'post_status'    => 'publish',
		);

		$tax_query = array();

		if ( ! empty( $args['type'] ) ) {
			$tax_query[] = array(
				'taxonomy' => 'breed_type',
				'field'    => 'slug',
				'terms'    => sanitize_text_field( $args['type'] ),
			);
		}

		if ( ! empty( $args['origin'] ) ) {
			$tax_query[] = array(
				'taxonomy' => 'breed_origin',
				'field'    => 'slug',
				'terms'    => sanitize_text_field( $args['origin'] ),
			);
		}

		if ( count( $tax_query ) > 1 ) {
			$tax_query['relation'] = 'AND';
		}

		if ( ! empty( $tax_query ) ) {
			$query_args['tax_query'] = $tax_query;
		}

		$query = new WP_Query( $query_args );

		ob_start();

		if ( $query->have_posts() ) {
			echo '<div class="pbm-breed-' . esc_attr( $args['layout'] ) . ' pbm-grid-container" style="direction:rtl;">';
			while ( $query->have_posts() ) {
				$query->the_post();
				echo PBM_Template_Loader::get_template_part( 'breed-card', array( 'post_id' => get_the_ID() ) );
			}
			echo '</div>';
			wp_reset_postdata();
		} else {
			echo '<p class="description" style="direction:rtl;">' . __( 'هیچ نژادی یافت نشد.', 'pigeon-breed-manager' ) . '</p>';
		}

		return ob_get_clean();
	}

	/**
	 * [pigeon_breed_search] - Search and Filter Form
	 */
	public function shortcode_breed_search( $atts ) {
		ob_start();
		?>
		<div class="pbm-shortcode-search-box" style="direction: rtl;">
			<form method="get" action="<?php echo esc_url( get_post_type_archive_link( 'pigeon_breed' ) ); ?>" class="pbm-archive-filter-form">
				<div class="pbm-filter-row" style="display: flex; gap: 10px; flex-wrap: wrap;">
					<input type="text" name="pbm_search" placeholder="<?php _e( 'جستجوی نام نژاد کبوتر...', 'pigeon-breed-manager' ); ?>" style="flex: 1; padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;">

					<select name="pbm_type" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;">
						<option value=""><?php _e( 'همه نوع نژادها', 'pigeon-breed-manager' ); ?></option>
						<?php
						$types = get_terms( array( 'taxonomy' => 'breed_type', 'hide_empty' => false ) );
						foreach ( $types as $type ) {
							echo '<option value="' . esc_attr( $type->slug ) . '">' . esc_html( $type->name ) . '</option>';
						}
						?>
					</select>

					<select name="pbm_origin" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px;">
						<option value=""><?php _e( 'همه خاستگاه‌ها', 'pigeon-breed-manager' ); ?></option>
						<?php
						$origins = get_terms( array( 'taxonomy' => 'breed_origin', 'hide_empty' => false ) );
						foreach ( $origins as $origin ) {
							echo '<option value="' . esc_attr( $origin->slug ) . '">' . esc_html( $origin->name ) . '</option>';
						}
						?>
					</select>

					<button type="submit" class="button button-primary" style="padding: 8px 20px; background: #0073aa; color: #fff; border: none; border-radius: 4px; cursor: pointer;"><?php _e( 'جستجو', 'pigeon-breed-manager' ); ?></button>
				</div>
			</form>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * [pigeon_breed_card id="123"] - Specific Breed Card
	 */
	public function shortcode_breed_card( $atts ) {
		$args = shortcode_atts( array(
			'id' => 0,
		), $atts );

		$post_id = intval( $args['id'] );
		if ( ! $post_id ) {
			return '';
		}

		ob_start();
		echo '<div style="direction:rtl; max-width: 380px;">';
		echo PBM_Template_Loader::get_template_part( 'breed-card', array( 'post_id' => $post_id ) );
		echo '</div>';
		return ob_get_clean();
	}

	/**
	 * [pigeon_breed_info id="123"] - Specifications table of a single breed
	 */
	public function shortcode_breed_info( $atts ) {
		$args = shortcode_atts( array(
			'id'    => 0,
			'group' => 'physical', // physical, behavioral, care
		), $atts );

		$post_id = intval( $args['id'] );
		if ( ! $post_id ) {
			return '';
		}

		ob_start();
		echo '<div style="direction:rtl;">';
		echo PBM_Template_Loader::get_template_part( 'breed-meta-table', array( 'post_id' => $post_id, 'group' => $args['group'] ) );
		echo '</div>';
		return ob_get_clean();
	}

	/**
	 * [pigeon_breed_types] - List of breed types
	 */
	public function shortcode_breed_types( $atts ) {
		$terms = get_terms( array(
			'taxonomy'   => 'breed_type',
			'hide_empty' => false,
		) );

		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			return '';
		}

		ob_start();
		echo '<ul class="pbm-types-list" style="direction:rtl; list-style:square; padding-right:20px;">';
		foreach ( $terms as $term ) {
			$link = get_term_link( $term );
			echo '<li><a href="' . esc_url( $link ) . '" style="text-decoration:none; font-weight:bold; color:#0073aa;">' . esc_html( $term->name ) . '</a> (' . esc_html( $term->count ) . ' ' . __( 'نژاد', 'pigeon-breed-manager' ) . ')</li>';
		}
		echo '</ul>';
		return ob_get_clean();
	}

	/**
	 * [pigeon_breed_origins] - List of origins
	 */
	public function shortcode_breed_origins( $atts ) {
		$terms = get_terms( array(
			'taxonomy'   => 'breed_origin',
			'hide_empty' => false,
		) );

		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			return '';
		}

		ob_start();
		echo '<ul class="pbm-origins-list" style="direction:rtl; list-style:disc; padding-right:20px;">';
		foreach ( $terms as $term ) {
			$link = get_term_link( $term );
			echo '<li><a href="' . esc_url( $link ) . '" style="text-decoration:none; font-weight:bold; color:#2ecc71;">' . esc_html( $term->name ) . '</a> (' . esc_html( $term->count ) . ' ' . __( 'نژاد', 'pigeon-breed-manager' ) . ')</li>';
		}
		echo '</ul>';
		return ob_get_clean();
	}
}
