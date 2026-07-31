<?php
/**
 * Elementor Widget: Search & Filter Form
 *
 * @package PigeonBreedManager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PBM_Widget_Search_Filter extends \Elementor\Widget_Base {

	public function get_name() {
		return 'pbm_search_filter';
	}

	public function get_title() {
		return __( 'فرم فیلتر و جستجو (Breed Search & Filter)', 'pigeon-breed-manager' );
	}

	public function get_icon() {
		return 'eicon-search';
	}

	public function get_categories() {
		return [ 'pbm-category' ];
	}

	protected function render() {
		$archive_link = get_post_type_archive_link( 'pigeon_breed' );
		?>
		<div class="pbm-elementor-search-filter" style="direction: rtl;">
			<form method="get" action="<?php echo esc_url( $archive_link ); ?>" class="pbm-archive-filter-form">
				<div class="pbm-filter-row" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
					<input type="text" name="pbm_search" placeholder="<?php _e( 'جستجوی نام نژاد کبوتر...', 'pigeon-breed-manager' ); ?>" style="flex: 1; padding: 10px 15px; border: 1px solid #ddd; border-radius: 4px;">

					<select name="pbm_type" style="padding: 10px 15px; border: 1px solid #ddd; border-radius: 4px; background:#fff;">
						<option value=""><?php _e( 'همه نوع نژادها', 'pigeon-breed-manager' ); ?></option>
						<?php
						$types = get_terms( [ 'taxonomy' => 'breed_type', 'hide_empty' => false ] );
						foreach ( $types as $type ) {
							echo '<option value="' . esc_attr( $type->slug ) . '">' . esc_html( $type->name ) . '</option>';
						}
						?>
					</select>

					<select name="pbm_origin" style="padding: 10px 15px; border: 1px solid #ddd; border-radius: 4px; background:#fff;">
						<option value=""><?php _e( 'همه خاستگاه‌ها', 'pigeon-breed-manager' ); ?></option>
						<?php
						$origins = get_terms( [ 'taxonomy' => 'breed_origin', 'hide_empty' => false ] );
						foreach ( $origins as $origin ) {
							echo '<option value="' . esc_attr( $origin->slug ) . '">' . esc_html( $origin->name ) . '</option>';
						}
						?>
					</select>

					<button type="submit" class="button" style="padding: 10px 25px; background: #0073aa; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight:bold;"><?php _e( 'جستجو و فیلتر', 'pigeon-breed-manager' ); ?></button>
				</div>
			</form>
		</div>
		<?php
	}
}
