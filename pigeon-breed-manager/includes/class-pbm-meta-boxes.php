<?php
/**
 * Register Custom Metaboxes for 'pigeon_breed' Custom Post Type
 *
 * @package PigeonBreedManager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PBM_Meta_Boxes {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'register_meta_boxes' ) );
		add_action( 'save_post_pigeon_breed', array( $this, 'save_meta_boxes' ) );
	}

	/**
	 * Register Metaboxes
	 */
	public function register_meta_boxes() {
		if ( PBM_Settings::get_option( 'enable_meta_boxes', 'yes' ) !== 'yes' ) {
			return;
		}

		add_meta_box(
			'pbm_breed_general_meta',
			__( 'اطلاعات عمومی نژاد', 'pigeon-breed-manager' ),
			array( $this, 'render_general_meta_box' ),
			'pigeon_breed',
			'normal',
			'high'
		);

		add_meta_box(
			'pbm_breed_physical_meta',
			__( 'ویژگی‌های ظاهری نژاد', 'pigeon-breed-manager' ),
			array( $this, 'render_physical_meta_box' ),
			'pigeon_breed',
			'normal',
			'default'
		);

		add_meta_box(
			'pbm_breed_behavioral_meta',
			__( 'ویژگی‌های رفتاری نژاد', 'pigeon-breed-manager' ),
			array( $this, 'render_behavioral_meta_box' ),
			'pigeon_breed',
			'normal',
			'default'
		);

		add_meta_box(
			'pbm_breed_care_meta',
			__( 'نگهداری و پرورش نژاد', 'pigeon-breed-manager' ),
			array( $this, 'render_care_meta_box' ),
			'pigeon_breed',
			'normal',
			'default'
		);

		add_meta_box(
			'pbm_breed_infographic_meta',
			__( 'اطلاعات اینفوگرافی و رسانه', 'pigeon-breed-manager' ),
			array( $this, 'render_infographic_meta_box' ),
			'pigeon_breed',
			'normal',
			'default'
		);

		add_meta_box(
			'pbm_breed_seo_meta',
			__( 'اطلاعات سئو تخصصی', 'pigeon-breed-manager' ),
			array( $this, 'render_seo_meta_box' ),
			'pigeon_breed',
			'normal',
			'low'
		);
	}

	/**
	 * Render General Meta Box
	 */
	public function render_general_meta_box( $post ) {
		wp_nonce_field( 'pbm_save_meta', 'pbm_meta_nonce' );

		$fa_name      = get_post_meta( $post->ID, 'pbm_fa_name', true );
		$en_name      = get_post_meta( $post->ID, 'pbm_en_name', true );
		$scientific   = get_post_meta( $post->ID, 'pbm_scientific_name', true );
		$origin_desc  = get_post_meta( $post->ID, 'pbm_origin_desc', true );
		$history_age  = get_post_meta( $post->ID, 'pbm_history_age', true );
		$rarity       = get_post_meta( $post->ID, 'pbm_rarity', true );
		$main_use     = get_post_meta( $post->ID, 'pbm_main_use', true );

		?>
		<div class="pbm-meta-box-wrapper">
			<div class="pbm-meta-field">
				<label for="pbm_fa_name"><?php _e( 'نام فارسی نژاد', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_fa_name" name="pbm_fa_name" value="<?php echo esc_attr( $fa_name ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_en_name"><?php _e( 'نام انگلیسی نژاد', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_en_name" name="pbm_en_name" value="<?php echo esc_attr( $en_name ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_scientific_name"><?php _e( 'نام علمی/استاندارد', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_scientific_name" name="pbm_scientific_name" value="<?php echo esc_attr( $scientific ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_origin_desc"><?php _e( 'کشور یا منطقه خاستگاه (توضیحی)', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_origin_desc" name="pbm_origin_desc" value="<?php echo esc_attr( $origin_desc ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_history_age"><?php _e( 'قدمت تقریبی', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_history_age" name="pbm_history_age" value="<?php echo esc_attr( $history_age ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_rarity"><?php _e( 'وضعیت کمیابی', 'pigeon-breed-manager' ); ?></label>
				<select id="pbm_rarity" name="pbm_rarity" class="widefat">
					<option value="common" <?php selected( $rarity, 'common' ); ?>><?php _e( 'رایج', 'pigeon-breed-manager' ); ?></option>
					<option value="semi-rare" <?php selected( $rarity, 'semi-rare' ); ?>><?php _e( 'نیمه‌کمیاب', 'pigeon-breed-manager' ); ?></option>
					<option value="rare" <?php selected( $rarity, 'rare' ); ?>><?php _e( 'کمیاب', 'pigeon-breed-manager' ); ?></option>
					<option value="very-rare" <?php selected( $rarity, 'very-rare' ); ?>><?php _e( 'بسیار کمیاب', 'pigeon-breed-manager' ); ?></option>
				</select>
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_main_use"><?php _e( 'کاربرد اصلی', 'pigeon-breed-manager' ); ?></label>
				<select id="pbm_main_use" name="pbm_main_use" class="widefat">
					<option value="ornamental" <?php selected( $main_use, 'ornamental' ); ?>><?php _e( 'زینتی', 'pigeon-breed-manager' ); ?></option>
					<option value="flying" <?php selected( $main_use, 'flying' ); ?>><?php _e( 'پروازی', 'pigeon-breed-manager' ); ?></option>
					<option value="racing" <?php selected( $main_use, 'racing' ); ?>><?php _e( 'مسابقه‌ای', 'pigeon-breed-manager' ); ?></option>
					<option value="meat" <?php selected( $main_use, 'meat' ); ?>><?php _e( 'گوشتی', 'pigeon-breed-manager' ); ?></option>
					<option value="show" <?php selected( $main_use, 'show' ); ?>><?php _e( 'نمایشی', 'pigeon-breed-manager' ); ?></option>
					<option value="hybrid" <?php selected( $main_use, 'hybrid' ); ?>><?php _e( 'ترکیبی', 'pigeon-breed-manager' ); ?></option>
				</select>
			</div>
		</div>
		<?php
	}

	/**
	 * Render Physical Meta Box
	 */
	public function render_physical_meta_box( $post ) {
		$body_size     = get_post_meta( $post->ID, 'pbm_body_size', true );
		$body_weight   = get_post_meta( $post->ID, 'pbm_body_weight', true );
		$head_shape    = get_post_meta( $post->ID, 'pbm_head_shape', true );
		$beak_shape    = get_post_meta( $post->ID, 'pbm_beak_shape', true );
		$eye_shape     = get_post_meta( $post->ID, 'pbm_eye_shape', true );
		$eye_color     = get_post_meta( $post->ID, 'pbm_eye_color', true );
		$leg_shape     = get_post_meta( $post->ID, 'pbm_leg_shape', true );
		$leg_feathered = get_post_meta( $post->ID, 'pbm_leg_feathered', true );
		$common_colors = get_post_meta( $post->ID, 'pbm_common_colors', true );
		$feather_patt  = get_post_meta( $post->ID, 'pbm_feather_pattern', true );
		$key_physical  = get_post_meta( $post->ID, 'pbm_key_physical', true );

		$weight_unit = PBM_Settings::get_option( 'weight_unit', 'گرم' );
		?>
		<div class="pbm-meta-box-wrapper grid-layout">
			<div class="pbm-meta-field">
				<label for="pbm_body_size"><?php _e( 'اندازه بدن', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_body_size" name="pbm_body_size" value="<?php echo esc_attr( $body_size ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_body_weight"><?php echo sprintf( __( 'وزن تقریبی (%s)', 'pigeon-breed-manager' ), $weight_unit ); ?></label>
				<input type="text" id="pbm_body_weight" name="pbm_body_weight" value="<?php echo esc_attr( $body_weight ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_head_shape"><?php _e( 'فرم سر', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_head_shape" name="pbm_head_shape" value="<?php echo esc_attr( $head_shape ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_beak_shape"><?php _e( 'فرم منقار', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_beak_shape" name="pbm_beak_shape" value="<?php echo esc_attr( $beak_shape ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_eye_shape"><?php _e( 'فرم چشم', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_eye_shape" name="pbm_eye_shape" value="<?php echo esc_attr( $eye_shape ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_eye_color"><?php _e( 'رنگ چشم', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_eye_color" name="pbm_eye_color" value="<?php echo esc_attr( $eye_color ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_leg_shape"><?php _e( 'فرم پا', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_leg_shape" name="pbm_leg_shape" value="<?php echo esc_attr( $leg_shape ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_leg_feathered"><?php _e( 'وجود پر در پا', 'pigeon-breed-manager' ); ?></label>
				<select id="pbm_leg_feathered" name="pbm_leg_feathered" class="widefat">
					<option value="no" <?php selected( $leg_feathered, 'no' ); ?>><?php _e( 'ندارد', 'pigeon-breed-manager' ); ?></option>
					<option value="yes" <?php selected( $leg_feathered, 'yes' ); ?>><?php _e( 'دارد', 'pigeon-breed-manager' ); ?></option>
				</select>
			</div>
			<div class="pbm-meta-field full-width">
				<label for="pbm_common_colors"><?php _e( 'رنگ‌بندی رایج', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_common_colors" name="pbm_common_colors" value="<?php echo esc_attr( $common_colors ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field full-width">
				<label for="pbm_feather_pattern"><?php _e( 'الگوی پرها', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_feather_pattern" name="pbm_feather_pattern" value="<?php echo esc_attr( $feather_patt ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field full-width">
				<label for="pbm_key_physical"><?php _e( 'ویژگی‌های شاخص ظاهری', 'pigeon-breed-manager' ); ?></label>
				<textarea id="pbm_key_physical" name="pbm_key_physical" rows="3" class="widefat"><?php echo esc_textarea( $key_physical ); ?></textarea>
			</div>
		</div>
		<?php
	}

	/**
	 * Render Behavioral Meta Box
	 */
	public function render_behavioral_meta_box( $post ) {
		$calmness     = get_post_meta( $post->ID, 'pbm_calmness', true );
		$intelligence = get_post_meta( $post->ID, 'pbm_intelligence', true );
		$sociability  = get_post_meta( $post->ID, 'pbm_sociability', true );
		$env_depend   = get_post_meta( $post->ID, 'pbm_env_dependency', true );
		$flight_abil  = get_post_meta( $post->ID, 'pbm_flight_ability', true );
		$flight_endur = get_post_meta( $post->ID, 'pbm_flight_endurance', true );
		$user_level   = get_post_meta( $post->ID, 'pbm_user_level', true );
		$mating_behav = get_post_meta( $post->ID, 'pbm_mating_behavior', true );
		$parent_behav = get_post_meta( $post->ID, 'pbm_parenting_behavior', true );

		?>
		<div class="pbm-meta-box-wrapper grid-layout">
			<div class="pbm-meta-field">
				<label for="pbm_calmness"><?php _e( 'میزان آرام بودن', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_calmness" name="pbm_calmness" value="<?php echo esc_attr( $calmness ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_intelligence"><?php _e( 'میزان هوش', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_intelligence" name="pbm_intelligence" value="<?php echo esc_attr( $intelligence ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_sociability"><?php _e( 'میزان اجتماعی بودن', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_sociability" name="pbm_sociability" value="<?php echo esc_attr( $sociability ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_env_dependency"><?php _e( 'میزان وابستگی به محیط', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_env_dependency" name="pbm_env_dependency" value="<?php echo esc_attr( $env_depend ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_flight_ability"><?php _e( 'توانایی پرواز', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_flight_ability" name="pbm_flight_ability" value="<?php echo esc_attr( $flight_abil ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_flight_endurance"><?php _e( 'استقامت پرواز', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_flight_endurance" name="pbm_flight_endurance" value="<?php echo esc_attr( $flight_endur ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_user_level"><?php _e( 'مناسب برای افراد', 'pigeon-breed-manager' ); ?></label>
				<select id="pbm_user_level" name="pbm_user_level" class="widefat">
					<option value="beginner" <?php selected( $user_level, 'beginner' ); ?>><?php _e( 'مبتدی', 'pigeon-breed-manager' ); ?></option>
					<option value="professional" <?php selected( $user_level, 'professional' ); ?>><?php _e( 'حرفه‌ای', 'pigeon-breed-manager' ); ?></option>
					<option value="both" <?php selected( $user_level, 'both' ); ?>><?php _e( 'هر دو', 'pigeon-breed-manager' ); ?></option>
				</select>
			</div>
			<div class="pbm-meta-field full-width">
				<label for="pbm_mating_behavior"><?php _e( 'رفتار جفت‌گیری', 'pigeon-breed-manager' ); ?></label>
				<textarea id="pbm_mating_behavior" name="pbm_mating_behavior" rows="2" class="widefat"><?php echo esc_textarea( $mating_behav ); ?></textarea>
			</div>
			<div class="pbm-meta-field full-width">
				<label for="pbm_parenting_behavior"><?php _e( 'رفتار والدینی', 'pigeon-breed-manager' ); ?></label>
				<textarea id="pbm_parenting_behavior" name="pbm_parenting_behavior" rows="2" class="widefat"><?php echo esc_textarea( $parent_behav ); ?></textarea>
			</div>
		</div>
		<?php
	}

	/**
	 * Render Care Meta Box
	 */
	public function render_care_meta_box( $post ) {
		$difficulty   = get_post_meta( $post->ID, 'pbm_care_difficulty', true );
		$nutrition    = get_post_meta( $post->ID, 'pbm_nutrition_needs', true );
		$cage_cond    = get_post_meta( $post->ID, 'pbm_cage_conditions', true );
		$sensitivities = get_post_meta( $post->ID, 'pbm_sensitivities', true );
		$diseases     = get_post_meta( $post->ID, 'pbm_common_diseases', true );
		$hygiene      = get_post_meta( $post->ID, 'pbm_hygiene_tips', true );
		$climate      = get_post_meta( $post->ID, 'pbm_suitable_climate', true );

		?>
		<div class="pbm-meta-box-wrapper grid-layout">
			<div class="pbm-meta-field">
				<label for="pbm_care_difficulty"><?php _e( 'سطح سختی نگهداری', 'pigeon-breed-manager' ); ?></label>
				<select id="pbm_care_difficulty" name="pbm_care_difficulty" class="widefat">
					<option value="easy" <?php selected( $difficulty, 'easy' ); ?>><?php _e( 'آسان', 'pigeon-breed-manager' ); ?></option>
					<option value="medium" <?php selected( $difficulty, 'medium' ); ?>><?php _e( 'متوسط', 'pigeon-breed-manager' ); ?></option>
					<option value="hard" <?php selected( $difficulty, 'hard' ); ?>><?php _e( 'سخت', 'pigeon-breed-manager' ); ?></option>
				</select>
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_suitable_climate"><?php _e( 'شرایط آب‌وهوایی مناسب', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_suitable_climate" name="pbm_suitable_climate" value="<?php echo esc_attr( $climate ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field full-width">
				<label for="pbm_nutrition_needs"><?php _e( 'نیازهای تغذیه‌ای', 'pigeon-breed-manager' ); ?></label>
				<textarea id="pbm_nutrition_needs" name="pbm_nutrition_needs" rows="2" class="widefat"><?php echo esc_textarea( $nutrition ); ?></textarea>
			</div>
			<div class="pbm-meta-field full-width">
				<label for="pbm_cage_conditions"><?php _e( 'شرایط مناسب قفس یا گنجه', 'pigeon-breed-manager' ); ?></label>
				<textarea id="pbm_cage_conditions" name="pbm_cage_conditions" rows="2" class="widefat"><?php echo esc_textarea( $cage_cond ); ?></textarea>
			</div>
			<div class="pbm-meta-field full-width">
				<label for="pbm_sensitivities"><?php _e( 'حساسیت‌های رایج', 'pigeon-breed-manager' ); ?></label>
				<textarea id="pbm_sensitivities" name="pbm_sensitivities" rows="2" class="widefat"><?php echo esc_textarea( $sensitivities ); ?></textarea>
			</div>
			<div class="pbm-meta-field full-width">
				<label for="pbm_common_diseases"><?php _e( 'بیماری‌های مستعد', 'pigeon-breed-manager' ); ?></label>
				<textarea id="pbm_common_diseases" name="pbm_common_diseases" rows="2" class="widefat"><?php echo esc_textarea( $diseases ); ?></textarea>
			</div>
			<div class="pbm-meta-field full-width">
				<label for="pbm_hygiene_tips"><?php _e( 'نکات بهداشتی', 'pigeon-breed-manager' ); ?></label>
				<textarea id="pbm_hygiene_tips" name="pbm_hygiene_tips" rows="2" class="widefat"><?php echo esc_textarea( $hygiene ); ?></textarea>
			</div>
		</div>
		<?php
	}

	/**
	 * Render Infographic Meta Box
	 */
	public function render_infographic_meta_box( $post ) {
		$score_beauty   = get_post_meta( $post->ID, 'pbm_score_beauty', true );
		$score_flight   = get_post_meta( $post->ID, 'pbm_score_flight', true );
		$score_strength = get_post_meta( $post->ID, 'pbm_score_strength', true );
		$score_breeding = get_post_meta( $post->ID, 'pbm_score_breeding', true );
		$score_economic = get_post_meta( $post->ID, 'pbm_score_economic', true );

		$color          = get_post_meta( $post->ID, 'pbm_breed_color', true );
		$icon_id        = get_post_meta( $post->ID, 'pbm_breed_icon', true );
		$info_img_id    = get_post_meta( $post->ID, 'pbm_infographic_image', true );
		$gallery_ids    = get_post_meta( $post->ID, 'pbm_gallery_images', true );
		$video_url      = get_post_meta( $post->ID, 'pbm_video_url', true );
		$pdf_file_id    = get_post_meta( $post->ID, 'pbm_pdf_file', true );

		$icon_url     = $icon_id ? wp_get_attachment_url( $icon_id ) : '';
		$info_img_url = $info_img_id ? wp_get_attachment_url( $info_img_id ) : '';
		$pdf_url      = $pdf_file_id ? wp_get_attachment_url( $pdf_file_id ) : '';

		if ( ! $color ) {
			$color = '#0073aa';
		}
		?>
		<div class="pbm-meta-box-wrapper grid-layout">
			<!-- Info scores (1 to 10) -->
			<div class="pbm-meta-field">
				<label for="pbm_score_beauty"><?php _e( 'امتیاز زیبایی (۱ تا ۱۰)', 'pigeon-breed-manager' ); ?></label>
				<input type="number" id="pbm_score_beauty" name="pbm_score_beauty" min="1" max="10" value="<?php echo esc_attr( $score_beauty ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_score_flight"><?php _e( 'امتیاز پرواز (۱ تا ۱۰)', 'pigeon-breed-manager' ); ?></label>
				<input type="number" id="pbm_score_flight" name="pbm_score_flight" min="1" max="10" value="<?php echo esc_attr( $score_flight ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_score_strength"><?php _e( 'امتیاز مقاومت بدنی (۱ تا ۱۰)', 'pigeon-breed-manager' ); ?></label>
				<input type="number" id="pbm_score_strength" name="pbm_score_strength" min="1" max="10" value="<?php echo esc_attr( $score_strength ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_score_breeding"><?php _e( 'امتیاز تکثیرپذیری (۱ تا ۱۰)', 'pigeon-breed-manager' ); ?></label>
				<input type="number" id="pbm_score_breeding" name="pbm_score_breeding" min="1" max="10" value="<?php echo esc_attr( $score_breeding ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_score_economic"><?php _e( 'امتیاز ارزش اقتصادی (۱ تا ۱۰)', 'pigeon-breed-manager' ); ?></label>
				<input type="number" id="pbm_score_economic" name="pbm_score_economic" min="1" max="10" value="<?php echo esc_attr( $score_economic ); ?>" class="widefat">
			</div>

			<!-- Color index -->
			<div class="pbm-meta-field">
				<label for="pbm_breed_color"><?php _e( 'رنگ شاخص نژاد', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_breed_color" name="pbm_breed_color" class="pbm-color-picker-input" value="<?php echo esc_attr( $color ); ?>">
			</div>

			<!-- Icon / Symbolic image upload -->
			<div class="pbm-meta-field">
				<label><?php _e( 'آیکون یا تصویر نمادین', 'pigeon-breed-manager' ); ?></label>
				<input type="hidden" name="pbm_breed_icon" class="pbm-image-id" value="<?php echo esc_attr( $icon_id ); ?>">
				<div class="pbm-image-preview">
					<?php if ( $icon_url ) : ?>
						<img src="<?php echo esc_url( $icon_url ); ?>" style="max-width: 50px; height: auto;" />
					<?php endif; ?>
				</div>
				<button type="button" class="button pbm-upload-image-btn"><?php _e( 'بارگذاری', 'pigeon-breed-manager' ); ?></button>
				<button type="button" class="button pbm-remove-image-btn" style="<?php echo $icon_id ? '' : 'display:none;'; ?>"><?php _e( 'حذف', 'pigeon-breed-manager' ); ?></button>
			</div>

			<!-- Infographic Image -->
			<div class="pbm-meta-field">
				<label><?php _e( 'تصویر اینفوگرافی', 'pigeon-breed-manager' ); ?></label>
				<input type="hidden" name="pbm_infographic_image" class="pbm-image-id" value="<?php echo esc_attr( $info_img_id ); ?>">
				<div class="pbm-image-preview">
					<?php if ( $info_img_url ) : ?>
						<img src="<?php echo esc_url( $info_img_url ); ?>" style="max-width: 150px; height: auto;" />
					<?php endif; ?>
				</div>
				<button type="button" class="button pbm-upload-image-btn"><?php _e( 'بارگذاری تصویر اینفوگرافی', 'pigeon-breed-manager' ); ?></button>
				<button type="button" class="button pbm-remove-image-btn" style="<?php echo $info_img_id ? '' : 'display:none;'; ?>"><?php _e( 'حذف', 'pigeon-breed-manager' ); ?></button>
			</div>

			<!-- Image Gallery (comma-separated attachment IDs) -->
			<div class="pbm-meta-field full-width">
				<label><?php _e( 'گالری تصاویر', 'pigeon-breed-manager' ); ?></label>
				<input type="hidden" name="pbm_gallery_images" id="pbm_gallery_images" value="<?php echo esc_attr( $gallery_ids ); ?>">
				<div class="pbm-gallery-preview" style="display: flex; gap: 10px; margin-bottom: 10px; flex-wrap: wrap;">
					<?php
					if ( $gallery_ids ) {
						$ids = explode( ',', $gallery_ids );
						foreach ( $ids as $id ) {
							$g_url = wp_get_attachment_url( trim( $id ) );
							if ( $g_url ) {
								echo '<div class="g-item" data-id="' . esc_attr( $id ) . '" style="position:relative;"><img src="' . esc_url( $g_url ) . '" style="max-width: 80px; height: auto; border:1px solid #ccc;" /><span class="pbm-remove-gallery-item" style="position:absolute; top:-5px; right:-5px; background:red; color:#fff; border-radius:50%; width:15px; height:15px; display:inline-flex; align-items:center; justify-content:center; font-size:10px; cursor:pointer;">&times;</span></div>';
							}
						}
					}
					?>
				</div>
				<button type="button" class="button pbm-upload-gallery-btn"><?php _e( 'افزودن به گالری', 'pigeon-breed-manager' ); ?></button>
			</div>

			<!-- Introduction Video URL -->
			<div class="pbm-meta-field full-width">
				<label for="pbm_video_url"><?php _e( 'ویدیوی معرفی (لینک آپارات، یوتیوب یا فایل ویدیو)', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_video_url" name="pbm_video_url" value="<?php echo esc_url( $video_url ); ?>" class="widefat">
			</div>

			<!-- Downloadable PDF Brochure -->
			<div class="pbm-meta-field full-width">
				<label><?php _e( 'فایل PDF یا بروشور قابل دانلود', 'pigeon-breed-manager' ); ?></label>
				<input type="hidden" name="pbm_pdf_file" class="pbm-file-id" value="<?php echo esc_attr( $pdf_file_id ); ?>">
				<div class="pbm-file-preview" style="margin-bottom: 10px;">
					<?php if ( $pdf_url ) : ?>
						<a href="<?php echo esc_url( $pdf_url ); ?>" target="_blank"><?php _e( 'مشاهده فایل بارگذاری شده', 'pigeon-breed-manager' ); ?></a>
					<?php endif; ?>
				</div>
				<button type="button" class="button pbm-upload-file-btn"><?php _e( 'بارگذاری فایل PDF', 'pigeon-breed-manager' ); ?></button>
				<button type="button" class="button pbm-remove-file-btn" style="<?php echo $pdf_file_id ? '' : 'display:none;'; ?>"><?php _e( 'حذف فایل', 'pigeon-breed-manager' ); ?></button>
			</div>
		</div>
		<?php
	}

	/**
	 * Render SEO Meta Box
	 */
	public function render_seo_meta_box( $post ) {
		$seo_title      = get_post_meta( $post->ID, 'pbm_seo_title', true );
		$seo_desc       = get_post_meta( $post->ID, 'pbm_seo_desc', true );
		$seo_keywords   = get_post_meta( $post->ID, 'pbm_seo_keywords', true );
		$share_text     = get_post_meta( $post->ID, 'pbm_share_text', true );
		$social_img_id  = get_post_meta( $post->ID, 'pbm_social_image', true );

		$social_img_url = $social_img_id ? wp_get_attachment_url( $social_img_id ) : '';
		?>
		<div class="pbm-meta-box-wrapper">
			<div class="pbm-meta-field">
				<label for="pbm_seo_title"><?php _e( 'عنوان سئو دمو', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_seo_title" name="pbm_seo_title" value="<?php echo esc_attr( $seo_title ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_seo_desc"><?php _e( 'توضیحات متا سئو', 'pigeon-breed-manager' ); ?></label>
				<textarea id="pbm_seo_desc" name="pbm_seo_desc" rows="3" class="widefat"><?php echo esc_textarea( $seo_desc ); ?></textarea>
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_seo_keywords"><?php _e( 'کلمات کلیدی (جدا شده با ویرگول)', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_seo_keywords" name="pbm_seo_keywords" value="<?php echo esc_attr( $seo_keywords ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label for="pbm_share_text"><?php _e( 'متن کوتاه برای اشتراک‌گذاری', 'pigeon-breed-manager' ); ?></label>
				<input type="text" id="pbm_share_text" name="pbm_share_text" value="<?php echo esc_attr( $share_text ); ?>" class="widefat">
			</div>
			<div class="pbm-meta-field">
				<label><?php _e( 'تصویر مخصوص شبکه‌های اجتماعی', 'pigeon-breed-manager' ); ?></label>
				<input type="hidden" name="pbm_social_image" class="pbm-image-id" value="<?php echo esc_attr( $social_img_id ); ?>">
				<div class="pbm-image-preview">
					<?php if ( $social_img_url ) : ?>
						<img src="<?php echo esc_url( $social_img_url ); ?>" style="max-width: 150px; height: auto;" />
					<?php endif; ?>
				</div>
				<button type="button" class="button pbm-upload-image-btn"><?php _e( 'انتخاب تصویر شبکه اجتماعی', 'pigeon-breed-manager' ); ?></button>
				<button type="button" class="button pbm-remove-image-btn" style="<?php echo $social_img_id ? '' : 'display:none;'; ?>"><?php _e( 'حذف تصویر', 'pigeon-breed-manager' ); ?></button>
			</div>
		</div>
		<?php
	}

	/**
	 * Save Metaboxes values on post save
	 */
	public function save_meta_boxes( $post_id ) {
		// Nonce check
		if ( ! isset( $_POST['pbm_meta_nonce'] ) || ! wp_verify_nonce( $_POST['pbm_meta_nonce'], 'pbm_save_meta' ) ) {
			return;
		}

		// Check autosave
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		// Check user permissions
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// Fields array list with their respective sanitization methods
		$fields = array(
			'pbm_fa_name'            => 'sanitize_text_field',
			'pbm_en_name'            => 'sanitize_text_field',
			'pbm_scientific_name'    => 'sanitize_text_field',
			'pbm_origin_desc'        => 'sanitize_text_field',
			'pbm_history_age'        => 'sanitize_text_field',
			'pbm_rarity'             => 'sanitize_text_field',
			'pbm_main_use'           => 'sanitize_text_field',

			'pbm_body_size'          => 'sanitize_text_field',
			'pbm_body_weight'        => 'sanitize_text_field',
			'pbm_head_shape'         => 'sanitize_text_field',
			'pbm_beak_shape'         => 'sanitize_text_field',
			'pbm_eye_shape'          => 'sanitize_text_field',
			'pbm_eye_color'          => 'sanitize_text_field',
			'pbm_leg_shape'          => 'sanitize_text_field',
			'pbm_leg_feathered'      => 'sanitize_text_field',
			'pbm_common_colors'      => 'sanitize_text_field',
			'pbm_feather_pattern'    => 'sanitize_text_field',
			'pbm_key_physical'       => 'sanitize_textarea_field',

			'pbm_calmness'           => 'sanitize_text_field',
			'pbm_intelligence'       => 'sanitize_text_field',
			'pbm_sociability'        => 'sanitize_text_field',
			'pbm_env_dependency'     => 'sanitize_text_field',
			'pbm_flight_ability'     => 'sanitize_text_field',
			'pbm_flight_endurance'   => 'sanitize_text_field',
			'pbm_user_level'         => 'sanitize_text_field',
			'pbm_mating_behavior'    => 'sanitize_textarea_field',
			'pbm_parenting_behavior' => 'sanitize_textarea_field',

			'pbm_care_difficulty'    => 'sanitize_text_field',
			'pbm_suitable_climate'   => 'sanitize_text_field',
			'pbm_nutrition_needs'    => 'sanitize_textarea_field',
			'pbm_cage_conditions'    => 'sanitize_textarea_field',
			'pbm_sensitivities'      => 'sanitize_textarea_field',
			'pbm_common_diseases'    => 'sanitize_textarea_field',
			'pbm_hygiene_tips'       => 'sanitize_textarea_field',

			'pbm_score_beauty'       => 'absint',
			'pbm_score_flight'       => 'absint',
			'pbm_score_strength'     => 'absint',
			'pbm_score_breeding'     => 'absint',
			'pbm_score_economic'     => 'absint',
			'pbm_breed_color'        => 'sanitize_hex_color',
			'pbm_breed_icon'         => 'sanitize_text_field',
			'pbm_infographic_image'  => 'sanitize_text_field',
			'pbm_gallery_images'     => 'sanitize_text_field',
			'pbm_video_url'          => 'esc_url_raw',
			'pbm_pdf_file'           => 'sanitize_text_field',

			'pbm_seo_title'          => 'sanitize_text_field',
			'pbm_seo_desc'           => 'sanitize_textarea_field',
			'pbm_seo_keywords'       => 'sanitize_text_field',
			'pbm_share_text'         => 'sanitize_text_field',
			'pbm_social_image'       => 'sanitize_text_field',
		);

		foreach ( $fields as $field_key => $sanitize_func ) {
			if ( isset( $_POST[ $field_key ] ) ) {
				$val = $_POST[ $field_key ];
				if ( $sanitize_func === 'esc_url_raw' ) {
					$clean_val = esc_url_raw( $val );
				} elseif ( function_exists( $sanitize_func ) ) {
					$clean_val = call_user_func( $sanitize_func, $val );
				} else {
					$clean_val = sanitize_text_field( $val );
				}
				update_post_meta( $post_id, $field_key, $clean_val );
			}
		}
	}
}
