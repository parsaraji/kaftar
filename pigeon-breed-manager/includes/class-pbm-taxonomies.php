<?php
/**
 * Register Taxonomies 'breed_type' and 'breed_origin'
 *
 * @package PigeonBreedManager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PBM_Taxonomies {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_taxonomies' ) );

		// Add custom term meta fields for breed_type and breed_origin
		add_action( 'breed_type_add_form_fields', array( $this, 'add_breed_type_fields' ), 10, 2 );
		add_action( 'breed_type_edit_form_fields', array( $this, 'edit_breed_type_fields' ), 10, 2 );
		add_action( 'created_breed_type', array( $this, 'save_breed_type_meta' ), 10, 2 );
		add_action( 'edited_breed_type', array( $this, 'save_breed_type_meta' ), 10, 2 );

		add_action( 'breed_origin_add_form_fields', array( $this, 'add_breed_origin_fields' ), 10, 2 );
		add_action( 'breed_origin_edit_form_fields', array( $this, 'edit_breed_origin_fields' ), 10, 2 );
		add_action( 'created_breed_origin', array( $this, 'save_breed_origin_meta' ), 10, 2 );
		add_action( 'edited_breed_origin', array( $this, 'save_breed_origin_meta' ), 10, 2 );
	}

	/**
	 * Register Taxonomies
	 */
	public function register_taxonomies() {
		$type_slug   = PBM_Settings::get_option( 'breed_type_slug', 'breed-type' );
		$origin_slug = PBM_Settings::get_option( 'breed_origin_slug', 'breed-origin' );

		// Breed Type Taxonomy
		$labels_type = array(
			'name'                       => _x( 'نوع نژادها', 'Taxonomy General Name', 'pigeon-breed-manager' ),
			'singular_name'              => _x( 'نوع نژاد', 'Taxonomy Singular Name', 'pigeon-breed-manager' ),
			'menu_name'                  => __( 'نوع نژاد', 'pigeon-breed-manager' ),
			'all_items'                  => __( 'همه نوع نژادها', 'pigeon-breed-manager' ),
			'parent_item'                => __( 'نوع نژاد والد', 'pigeon-breed-manager' ),
			'parent_item_colon'          => __( 'نوع نژاد والد:', 'pigeon-breed-manager' ),
			'new_item_name'              => __( 'نام نوع نژاد جدید', 'pigeon-breed-manager' ),
			'add_new_item'               => __( 'افزودن نوع نژاد جدید', 'pigeon-breed-manager' ),
			'edit_item'                  => __( 'ویرایش نوع نژاد', 'pigeon-breed-manager' ),
			'update_item'                => __( 'بروزرسانی نوع نژاد', 'pigeon-breed-manager' ),
			'view_item'                  => __( 'مشاهده نوع نژاد', 'pigeon-breed-manager' ),
			'separate_items_with_commas' => __( 'نوع‌ها را با ویرگول جدا کنید', 'pigeon-breed-manager' ),
			'add_or_remove_items'        => __( 'افزودن یا حذف نوع نژاد', 'pigeon-breed-manager' ),
			'choose_from_most_used'      => __( 'انتخاب از محبوب‌ترین نوع‌ها', 'pigeon-breed-manager' ),
			'popular_items'              => __( 'نوع‌های محبوب', 'pigeon-breed-manager' ),
			'search_items'               => __( 'جستجوی نوع نژاد', 'pigeon-breed-manager' ),
			'not_found'                  => __( 'نوع نژادی یافت نشد', 'pigeon-breed-manager' ),
			'no_terms'                   => __( 'بدون نوع نژاد', 'pigeon-breed-manager' ),
			'items_list'                 => __( 'لیست نوع نژادها', 'pigeon-breed-manager' ),
			'items_list_navigation'      => __( 'ناوبری لیست نوع نژادها', 'pigeon-breed-manager' ),
		);

		$args_type = array(
			'labels'            => $labels_type,
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => true,
			'show_tagcloud'     => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'         => $type_slug,
				'with_front'   => false,
				'hierarchical' => true,
			),
		);

		register_taxonomy( 'breed_type', array( 'pigeon_breed' ), $args_type );

		// Breed Origin Taxonomy
		$labels_origin = array(
			'name'                       => _x( 'خاستگاه‌های نژاد', 'Taxonomy General Name', 'pigeon-breed-manager' ),
			'singular_name'              => _x( 'خاستگاه نژاد', 'Taxonomy Singular Name', 'pigeon-breed-manager' ),
			'menu_name'                  => __( 'خاستگاه نژاد', 'pigeon-breed-manager' ),
			'all_items'                  => __( 'همه خاستگاه‌ها', 'pigeon-breed-manager' ),
			'parent_item'                => __( 'خاستگاه والد', 'pigeon-breed-manager' ),
			'parent_item_colon'          => __( 'خاستگاه والد:', 'pigeon-breed-manager' ),
			'new_item_name'              => __( 'نام خاستگاه جدید', 'pigeon-breed-manager' ),
			'add_new_item'               => __( 'افزودن خاستگاه جدید', 'pigeon-breed-manager' ),
			'edit_item'                  => __( 'ویرایش خاستگاه', 'pigeon-breed-manager' ),
			'update_item'                => __( 'بروزرسانی خاستگاه', 'pigeon-breed-manager' ),
			'view_item'                  => __( 'مشاهده خاستگاه', 'pigeon-breed-manager' ),
			'separate_items_with_commas' => __( 'خاستگاه‌ها را با ویرگول جدا کنید', 'pigeon-breed-manager' ),
			'add_or_remove_items'        => __( 'افزودن یا حذف خاستگاه', 'pigeon-breed-manager' ),
			'choose_from_most_used'      => __( 'انتخاب از محبوب‌ترین خاستگاه‌ها', 'pigeon-breed-manager' ),
			'popular_items'              => __( 'خاستگاه‌های محبوب', 'pigeon-breed-manager' ),
			'search_items'               => __( 'جستجوی خاستگاه نژاد', 'pigeon-breed-manager' ),
			'not_found'                  => __( 'خاستگاهی یافت نشد', 'pigeon-breed-manager' ),
			'no_terms'                   => __( 'بدون خاستگاه', 'pigeon-breed-manager' ),
			'items_list'                 => __( 'لیست خاستگاه‌ها', 'pigeon-breed-manager' ),
			'items_list_navigation'      => __( 'ناوبری لیست خاستگاه‌ها', 'pigeon-breed-manager' ),
		);

		$args_origin = array(
			'labels'            => $labels_origin,
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => true,
			'show_tagcloud'     => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'         => $origin_slug,
				'with_front'   => false,
				'hierarchical' => true,
			),
		);

		register_taxonomy( 'breed_origin', array( 'pigeon_breed' ), $args_origin );
	}

	/**
	 * Add custom meta fields to breed_type form (Add mode)
	 */
	public function add_breed_type_fields() {
		?>
		<div class="form-field term-group">
			<label for="pbm_type_image"><?php _e( 'تصویر شاخص نوع نژاد', 'pigeon-breed-manager' ); ?></label>
			<input type="hidden" id="pbm_type_image" name="pbm_type_image" class="pbm-image-id" value="">
			<div class="pbm-image-preview" style="margin-bottom: 10px;"></div>
			<button type="button" class="button pbm-upload-image-btn"><?php _e( 'انتخاب تصویر', 'pigeon-breed-manager' ); ?></button>
			<button type="button" class="button pbm-remove-image-btn" style="display: none;"><?php _e( 'حذف تصویر', 'pigeon-breed-manager' ); ?></button>
			<p class="description"><?php _e( 'تصویری برای نمایش در آرشیو این نوع نژاد انتخاب کنید.', 'pigeon-breed-manager' ); ?></p>
		</div>
		<div class="form-field">
			<label for="pbm_type_color"><?php _e( 'رنگ شاخص', 'pigeon-breed-manager' ); ?></label>
			<input type="text" id="pbm_type_color" name="pbm_type_color" class="pbm-color-picker-input" value="#0073aa">
			<p class="description"><?php _e( 'رنگ شاخص این نوع نژاد جهت طراحی‌های فرانت‌اند.', 'pigeon-breed-manager' ); ?></p>
		</div>
		<div class="form-field">
			<label for="pbm_type_extra_info"><?php _e( 'اطلاعات تکمیلی', 'pigeon-breed-manager' ); ?></label>
			<textarea id="pbm_type_extra_info" name="pbm_type_extra_info" rows="3"></textarea>
		</div>
		<?php
	}

	/**
	 * Edit custom meta fields to breed_type form (Edit mode)
	 */
	public function edit_breed_type_fields( $term ) {
		$image_id   = get_term_meta( $term->term_id, 'pbm_type_image', true );
		$color      = get_term_meta( $term->term_id, 'pbm_type_color', true );
		$extra_info = get_term_meta( $term->term_id, 'pbm_type_extra_info', true );

		if ( ! $color ) {
			$color = '#0073aa';
		}

		$image_url = $image_id ? wp_get_attachment_url( $image_id ) : '';
		?>
		<tr class="form-field term-group-wrap">
			<th scope="row"><label for="pbm_type_image"><?php _e( 'تصویر شاخص نوع نژاد', 'pigeon-breed-manager' ); ?></label></th>
			<td>
				<input type="hidden" id="pbm_type_image" name="pbm_type_image" class="pbm-image-id" value="<?php echo esc_attr( $image_id ); ?>">
				<div class="pbm-image-preview" style="margin-bottom: 10px;">
					<?php if ( $image_url ) : ?>
						<img src="<?php echo esc_url( $image_url ); ?>" style="max-width: 150px; height: auto;" />
					<?php endif; ?>
				</div>
				<button type="button" class="button pbm-upload-image-btn"><?php _e( 'انتخاب تصویر', 'pigeon-breed-manager' ); ?></button>
				<button type="button" class="button pbm-remove-image-btn" style="<?php echo $image_id ? '' : 'display: none;'; ?>"><?php _e( 'حذف تصویر', 'pigeon-breed-manager' ); ?></button>
				<p class="description"><?php _e( 'تصویری برای نمایش در آرشیو این نوع نژاد انتخاب کنید.', 'pigeon-breed-manager' ); ?></p>
			</td>
		</tr>
		<tr class="form-field">
			<th scope="row"><label for="pbm_type_color"><?php _e( 'رنگ شاخص', 'pigeon-breed-manager' ); ?></label></th>
			<td>
				<input type="text" id="pbm_type_color" name="pbm_type_color" class="pbm-color-picker-input" value="<?php echo esc_attr( $color ); ?>">
				<p class="description"><?php _e( 'رنگ شاخص این نوع نژاد جهت طراحی‌های فرانت‌اند.', 'pigeon-breed-manager' ); ?></p>
			</td>
		</tr>
		<tr class="form-field">
			<th scope="row"><label for="pbm_type_extra_info"><?php _e( 'اطلاعات تکمیلی', 'pigeon-breed-manager' ); ?></label></th>
			<td>
				<textarea id="pbm_type_extra_info" name="pbm_type_extra_info" rows="3"><?php echo esc_textarea( $extra_info ); ?></textarea>
			</td>
		</tr>
		<?php
	}

	/**
	 * Save breed_type taxonomy meta
	 */
	public function save_breed_type_meta( $term_id ) {
		if ( isset( $_POST['pbm_type_image'] ) ) {
			update_term_meta( $term_id, 'pbm_type_image', sanitize_text_field( $_POST['pbm_type_image'] ) );
		}
		if ( isset( $_POST['pbm_type_color'] ) ) {
			update_term_meta( $term_id, 'pbm_type_color', sanitize_hex_color( $_POST['pbm_type_color'] ) );
		}
		if ( isset( $_POST['pbm_type_extra_info'] ) ) {
			update_term_meta( $term_id, 'pbm_type_extra_info', sanitize_textarea_field( $_POST['pbm_type_extra_info'] ) );
		}
	}

	/**
	 * Add custom meta fields to breed_origin form (Add mode)
	 */
	public function add_breed_origin_fields() {
		?>
		<div class="form-field term-group">
			<label for="pbm_origin_image"><?php _e( 'تصویر یا نماد کشور/منطقه', 'pigeon-breed-manager' ); ?></label>
			<input type="hidden" id="pbm_origin_image" name="pbm_origin_image" class="pbm-image-id" value="">
			<div class="pbm-image-preview" style="margin-bottom: 10px;"></div>
			<button type="button" class="button pbm-upload-image-btn"><?php _e( 'انتخاب تصویر', 'pigeon-breed-manager' ); ?></button>
			<button type="button" class="button pbm-remove-image-btn" style="display: none;"><?php _e( 'حذف تصویر', 'pigeon-breed-manager' ); ?></button>
			<p class="description"><?php _e( 'تصویری برای نمایش در آرشیو این خاستگاه انتخاب کنید.', 'pigeon-breed-manager' ); ?></p>
		</div>
		<div class="form-field">
			<label for="pbm_origin_map"><?php _e( 'نقشه / کشور', 'pigeon-breed-manager' ); ?></label>
			<input type="text" id="pbm_origin_map" name="pbm_origin_map" value="">
			<p class="description"><?php _e( 'نام کشور یا لینک نقشه خاستگاه.', 'pigeon-breed-manager' ); ?></p>
		</div>
		<div class="form-field">
			<label for="pbm_origin_region"><?php _e( 'منطقه جغرافیایی', 'pigeon-breed-manager' ); ?></label>
			<input type="text" id="pbm_origin_region" name="pbm_origin_region" value="">
			<p class="description"><?php _e( 'منطقه جغرافیایی دقیق خاستگاه.', 'pigeon-breed-manager' ); ?></p>
		</div>
		<div class="form-field">
			<label for="pbm_origin_extra_info"><?php _e( 'اطلاعات تکمیلی', 'pigeon-breed-manager' ); ?></label>
			<textarea id="pbm_origin_extra_info" name="pbm_origin_extra_info" rows="3"></textarea>
		</div>
		<?php
	}

	/**
	 * Edit custom meta fields to breed_origin form (Edit mode)
	 */
	public function edit_breed_origin_fields( $term ) {
		$image_id   = get_term_meta( $term->term_id, 'pbm_origin_image', true );
		$map        = get_term_meta( $term->term_id, 'pbm_origin_map', true );
		$region     = get_term_meta( $term->term_id, 'pbm_origin_region', true );
		$extra_info = get_term_meta( $term->term_id, 'pbm_origin_extra_info', true );

		$image_url = $image_id ? wp_get_attachment_url( $image_id ) : '';
		?>
		<tr class="form-field term-group-wrap">
			<th scope="row"><label for="pbm_origin_image"><?php _e( 'تصویر یا نماد کشور/منطقه', 'pigeon-breed-manager' ); ?></label></th>
			<td>
				<input type="hidden" id="pbm_origin_image" name="pbm_origin_image" class="pbm-image-id" value="<?php echo esc_attr( $image_id ); ?>">
				<div class="pbm-image-preview" style="margin-bottom: 10px;">
					<?php if ( $image_url ) : ?>
						<img src="<?php echo esc_url( $image_url ); ?>" style="max-width: 150px; height: auto;" />
					<?php endif; ?>
				</div>
				<button type="button" class="button pbm-upload-image-btn"><?php _e( 'انتخاب تصویر', 'pigeon-breed-manager' ); ?></button>
				<button type="button" class="button pbm-remove-image-btn" style="<?php echo $image_id ? '' : 'display: none;'; ?>"><?php _e( 'حذف تصویر', 'pigeon-breed-manager' ); ?></button>
				<p class="description"><?php _e( 'تصویری برای نمایش در آرشیو این خاستگاه انتخاب کنید.', 'pigeon-breed-manager' ); ?></p>
			</td>
		</tr>
		<tr class="form-field">
			<th scope="row"><label for="pbm_origin_map"><?php _e( 'نقشه / کشور', 'pigeon-breed-manager' ); ?></label></th>
			<td>
				<input type="text" id="pbm_origin_map" name="pbm_origin_map" value="<?php echo esc_attr( $map ); ?>">
				<p class="description"><?php _e( 'نام کشور یا لینک نقشه خاستگاه.', 'pigeon-breed-manager' ); ?></p>
			</td>
		</tr>
		<tr class="form-field">
			<th scope="row"><label for="pbm_origin_region"><?php _e( 'منطقه جغرافیایی', 'pigeon-breed-manager' ); ?></label></th>
			<td>
				<input type="text" id="pbm_origin_region" name="pbm_origin_region" value="<?php echo esc_attr( $region ); ?>">
				<p class="description"><?php _e( 'منطقه جغرافیایی دقیق خاستگاه.', 'pigeon-breed-manager' ); ?></p>
			</td>
		</tr>
		<tr class="form-field">
			<th scope="row"><label for="pbm_origin_extra_info"><?php _e( 'اطلاعات تکمیلی', 'pigeon-breed-manager' ); ?></label></th>
			<td>
				<textarea id="pbm_origin_extra_info" name="pbm_origin_extra_info" rows="3"><?php echo esc_textarea( $extra_info ); ?></textarea>
			</td>
		</tr>
		<?php
	}

	/**
	 * Save breed_origin taxonomy meta
	 */
	public function save_breed_origin_meta( $term_id ) {
		if ( isset( $_POST['pbm_origin_image'] ) ) {
			update_term_meta( $term_id, 'pbm_origin_image', sanitize_text_field( $_POST['pbm_origin_image'] ) );
		}
		if ( isset( $_POST['pbm_origin_map'] ) ) {
			update_term_meta( $term_id, 'pbm_origin_map', sanitize_text_field( $_POST['pbm_origin_map'] ) );
		}
		if ( isset( $_POST['pbm_origin_region'] ) ) {
			update_term_meta( $term_id, 'pbm_origin_region', sanitize_text_field( $_POST['pbm_origin_region'] ) );
		}
		if ( isset( $_POST['pbm_origin_extra_info'] ) ) {
			update_term_meta( $term_id, 'pbm_origin_extra_info', sanitize_textarea_field( $_POST['pbm_origin_extra_info'] ) );
		}
	}
}
