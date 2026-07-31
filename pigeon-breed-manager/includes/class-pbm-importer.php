<?php
/**
 * Data Importer and Seeder Class
 *
 * @package PigeonBreedManager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PBM_Importer {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'admin_init', array( $this, 'handle_file_import' ) );
		add_action( 'admin_init', array( $this, 'handle_demo_seeder' ) );
		add_action( 'admin_init', array( $this, 'handle_clear_all_breeds' ) );
	}

	/**
	 * Run Import logic
	 */
	public function handle_file_import() {
		if ( ! isset( $_POST['pbm_run_import'] ) ) {
			return;
		}

		if ( ! isset( $_POST['pbm_importer_nonce'] ) || ! wp_verify_nonce( $_POST['pbm_importer_nonce'], 'pbm_import_nonce' ) ) {
			wp_die( __( 'اعتبارسنجی منقضی شده است.', 'pigeon-breed-manager' ) );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( __( 'شما دسترسی لازم را ندارید.', 'pigeon-breed-manager' ) );
		}

		if ( empty( $_FILES['pbm_import_file']['tmp_name'] ) ) {
			add_settings_error( 'pbm_messages', 'pbm_import_err', __( 'لطفاً یک فایل معتبر انتخاب کنید.', 'pigeon-breed-manager' ), 'error' );
			return;
		}

		$filepath = $_FILES['pbm_import_file']['tmp_name'];
		$filename = $_FILES['pbm_import_file']['name'];
		$ext      = pathinfo( $filename, PATHINFO_EXTENSION );

		$imported_count = 0;
		$errors         = array();

		if ( strtolower( $ext ) === 'json' ) {
			$json_data = file_get_contents( $filepath );
			$decoded   = json_decode( $json_data, true );

			if ( ! is_array( $decoded ) ) {
				add_settings_error( 'pbm_messages', 'pbm_import_err', __( 'ساختار فایل JSON معتبر نیست.', 'pigeon-breed-manager' ), 'error' );
				return;
			}

			foreach ( $decoded as $row ) {
				$res = $this->import_single_breed( $row );
				if ( is_wp_error( $res ) ) {
					$errors[] = $res->get_error_message();
				} else {
					$imported_count ++;
				}
			}
		} elseif ( strtolower( $ext ) === 'csv' ) {
			if ( ( $handle = fopen( $filepath, 'r' ) ) !== false ) {
				// Check for UTF-8 BOM
				$bom = fread( $handle, 3 );
				if ( $bom !== "\xEF\xBB\xBF" ) {
					rewind( $handle );
				}

				$headers = fgetcsv( $handle, 10000, ',' );

				if ( $headers ) {
					// Clean headers
					foreach ( $headers as $k => $h ) {
						$headers[ $k ] = trim( $h );
					}

					while ( ( $data = fgetcsv( $handle, 10000, ',' ) ) !== false ) {
						$row = array_combine( $headers, $data );
						if ( $row ) {
							$res = $this->import_single_breed( $row );
							if ( is_wp_error( $res ) ) {
								$errors[] = $res->get_error_message();
							} else {
								$imported_count ++;
							}
						}
					}
				}
				fclose( $handle );
			} else {
				add_settings_error( 'pbm_messages', 'pbm_import_err', __( 'خطا در خواندن فایل CSV.', 'pigeon-breed-manager' ), 'error' );
				return;
			}
		} else {
			add_settings_error( 'pbm_messages', 'pbm_import_err', __( 'فرمت فایل پشتیبانی نمی‌شود. فقط فایل‌های CSV و JSON مجاز هستند.', 'pigeon-breed-manager' ), 'error' );
			return;
		}

		if ( $imported_count > 0 ) {
			add_settings_error( 'pbm_messages', 'pbm_import_ok', sprintf( __( 'تعداد %d نژاد جدید با موفقیت درون‌ریزی شد.', 'pigeon-breed-manager' ), $imported_count ), 'updated' );
		}

		if ( ! empty( $errors ) ) {
			foreach ( $errors as $err ) {
				add_settings_error( 'pbm_messages', 'pbm_import_single_err', $err, 'error' );
			}
		}
	}

	/**
	 * Helper function to import a single pigeon breed from assoc array
	 */
	private function import_single_breed( $row ) {
		if ( empty( $row['title'] ) ) {
			return new WP_Error( 'missing_title', __( 'عنوان نژاد خالی است.', 'pigeon-breed-manager' ) );
		}

		// Create post
		$post_data = array(
			'post_title'   => sanitize_text_field( $row['title'] ),
			'post_content' => isset( $row['content'] ) ? wp_filter_post_content( $row['content'] ) : '',
			'post_status'  => 'publish',
			'post_type'    => 'pigeon_breed',
		);

		$post_id = wp_insert_post( $post_data );

		if ( is_wp_error( $post_id ) ) {
			return $post_id;
		}

		// Handle breed_type taxonomy
		if ( ! empty( $row['breed_type'] ) ) {
			$term_names = array_map( 'trim', explode( ',', $row['breed_type'] ) );
			$term_ids = array();
			foreach ( $term_names as $term_name ) {
				$term = term_exists( $term_name, 'breed_type' );
				if ( ! $term ) {
					$term = wp_insert_term( $term_name, 'breed_type' );
				}
				if ( ! is_wp_error( $term ) ) {
					$term_ids[] = intval( $term['term_id'] );
				}
			}
			wp_set_post_terms( $post_id, $term_ids, 'breed_type' );
		}

		// Handle breed_origin taxonomy
		if ( ! empty( $row['breed_origin'] ) ) {
			$term_names = array_map( 'trim', explode( ',', $row['breed_origin'] ) );
			$term_ids = array();
			foreach ( $term_names as $term_name ) {
				$term = term_exists( $term_name, 'breed_origin' );
				if ( ! $term ) {
					$term = wp_insert_term( $term_name, 'breed_origin' );
				}
				if ( ! is_wp_error( $term ) ) {
					$term_ids[] = intval( $term['term_id'] );
				}
			}
			wp_set_post_terms( $post_id, $term_ids, 'breed_origin' );
		}

		// Save all matching meta keys
		$meta_mapping = array(
			'fa_name'            => 'pbm_fa_name',
			'en_name'            => 'pbm_en_name',
			'scientific_name'    => 'pbm_scientific_name',
			'origin_desc'        => 'pbm_origin_desc',
			'history_age'        => 'pbm_history_age',
			'rarity'             => 'pbm_rarity',
			'main_use'           => 'pbm_main_use',
			'body_size'          => 'pbm_body_size',
			'body_weight'        => 'pbm_body_weight',
			'head_shape'         => 'pbm_head_shape',
			'beak_shape'         => 'pbm_beak_shape',
			'eye_shape'          => 'pbm_eye_shape',
			'eye_color'          => 'pbm_eye_color',
			'leg_shape'          => 'pbm_leg_shape',
			'leg_feathered'      => 'pbm_leg_feathered',
			'common_colors'      => 'pbm_common_colors',
			'feather_pattern'    => 'pbm_feather_pattern',
			'key_physical'       => 'pbm_key_physical',
			'calmness'           => 'pbm_calmness',
			'intelligence'       => 'pbm_intelligence',
			'sociability'        => 'pbm_sociability',
			'env_dependency'     => 'pbm_env_dependency',
			'flight_ability'     => 'pbm_flight_ability',
			'flight_endurance'   => 'pbm_flight_endurance',
			'user_level'         => 'pbm_user_level',
			'mating_behavior'    => 'pbm_mating_behavior',
			'parenting_behavior' => 'pbm_parenting_behavior',
			'care_difficulty'    => 'pbm_care_difficulty',
			'suitable_climate'   => 'pbm_suitable_climate',
			'nutrition_needs'    => 'pbm_nutrition_needs',
			'cage_conditions'    => 'pbm_cage_conditions',
			'sensitivities'      => 'pbm_sensitivities',
			'common_diseases'    => 'pbm_common_diseases',
			'hygiene_tips'       => 'pbm_hygiene_tips',
			'score_beauty'       => 'pbm_score_beauty',
			'score_flight'       => 'pbm_score_flight',
			'score_strength'     => 'pbm_score_strength',
			'score_breeding'     => 'pbm_score_breeding',
			'score_economic'     => 'pbm_score_economic',
			'breed_color'        => 'pbm_breed_color',
			'breed_icon'         => 'pbm_breed_icon',
			'infographic_image'  => 'pbm_infographic_image',
			'gallery_images'     => 'pbm_gallery_images',
			'video_url'          => 'pbm_video_url',
			'pdf_file'           => 'pbm_pdf_file',
			'seo_title'          => 'pbm_seo_title',
			'seo_desc'           => 'pbm_seo_desc',
			'seo_keywords'       => 'pbm_seo_keywords',
			'share_text'         => 'pbm_share_text',
			'social_image'       => 'pbm_social_image',
		);

		foreach ( $meta_mapping as $csv_key => $meta_key ) {
			if ( isset( $row[ $csv_key ] ) ) {
				$val = trim( $row[ $csv_key ] );
				if ( strpos( $meta_key, 'score_' ) !== false ) {
					$val = absint( $val );
				}
				update_post_meta( $post_id, $meta_key, $val );
			}
		}

		return $post_id;
	}

	/**
	 * Demo Seeder Logic
	 */
	public function handle_demo_seeder() {
		if ( ! isset( $_POST['pbm_seed_demo'] ) ) {
			return;
		}

		if ( ! isset( $_POST['pbm_seed_nonce'] ) || ! wp_verify_nonce( $_POST['pbm_seed_nonce'], 'pbm_seed_demo_nonce' ) ) {
			wp_die( __( 'اعتبارسنجی منقضی شده است.', 'pigeon-breed-manager' ) );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( __( 'شما دسترسی لازم را ندارید.', 'pigeon-breed-manager' ) );
		}

		// Create a single demo type, origin, and pigeon breed
		$type_term = term_exists( 'زینتی', 'breed_type' );
		if ( ! $type_term ) {
			$type_term = wp_insert_term( 'زینتی', 'breed_type', array(
				'description' => 'کبوترهای زینتی برای زیبایی و نمایش استفاده می‌شوند.',
			) );
			if ( ! is_wp_error( $type_term ) ) {
				update_term_meta( $type_term['term_id'], 'pbm_type_color', '#cc3333' );
				update_term_meta( $type_term['term_id'], 'pbm_type_extra_info', 'اطلاعات اضافی برای کبوترهای زینتی ایرانی و خارجی.' );
			}
		}

		$origin_term = term_exists( 'ایران', 'breed_origin' );
		if ( ! $origin_term ) {
			$origin_term = wp_insert_term( 'ایران', 'breed_origin', array(
				'description' => 'نژادهایی که خاستگاه اصلی یا توسعه یافته آن‌ها در کشور ایران است.',
			) );
			if ( ! is_wp_error( $origin_term ) ) {
				update_term_meta( $origin_term['term_id'], 'pbm_origin_map', 'ایران' );
				update_term_meta( $origin_term['term_id'], 'pbm_origin_region', 'خاورمیانه' );
			}
		}

		// Check if breed exists, if not create one
		$exists = get_page_by_title( 'کبوتر شیرازی (نمونه دمو)', OBJECT, 'pigeon_breed' );
		if ( ! $exists ) {
			$breed_data = array(
				'title'              => 'کبوتر شیرازی (نمونه دمو)',
				'content'            => 'کبوتر شیرازی یکی از زیباترین و اصیل‌ترین نژادهای کبوتر زینتی در ایران است.',
				'breed_type'         => 'زینتی',
				'breed_origin'       => 'ایران',
				'fa_name'            => 'کبوتر شیرازی',
				'en_name'            => 'Shirazi Pigeon',
				'scientific_name'    => 'Columba livia "Shirazi"',
				'origin_desc'        => 'ایران - فارس - شیراز',
				'history_age'        => 'حدود ۳۰۰ سال قبل',
				'rarity'             => 'semi-rare',
				'main_use'           => 'ornamental',
				'body_size'          => 'متوسط رو به درشت',
				'body_weight'        => '۴۵۰ گرم',
				'head_shape'         => 'گرد و کشیده بیضی',
				'beak_shape'         => 'سفید و متوسط ضخیم',
				'eye_shape'          => 'کروی و نافذ',
				'eye_color'          => 'سفید صدفی',
				'leg_shape'          => 'دارای پرهای ساق پای بسیار بلند و پهن',
				'leg_feathered'      => 'yes',
				'common_colors'      => 'سیاه شیرازی، زرد شیرازی، سرخ شیرازی',
				'feather_pattern'    => 'ترکیب سفید و سینه رنگی متقارن',
				'key_physical'       => 'پرهای ساق پای فوق‌العاده بلند و آرایش منظم قرینه رنگی بدنه',
				'calmness'           => 'بسیار آروم و با ابهت',
				'intelligence'       => 'عالی و به خوبی جلد می‌شود',
				'sociability'        => 'بسیار اجتماعی با سایر کبوتران',
				'env_dependency'     => 'بالا',
				'flight_ability'     => 'متوسط با پرواز سنگین',
				'flight_endurance'   => 'حدود ۳۰ دقیقه الی ۱ ساعت',
				'user_level'         => 'both',
				'mating_behavior'    => 'جفت دوستی شدید و باوقار',
				'parenting_behavior' => 'والدین عالی برای تغذیه جوجه‌ها',
				'care_difficulty'    => 'medium',
				'suitable_climate'   => 'گرم و خشک یا معتدل',
				'nutrition_needs'    => 'ترکیب ذرت، گندم، ارزن و جو دوسر',
				'cage_conditions'    => 'گنجه بزرگ با کف پوشال تمیز و کاملا خشک',
				'sensitivities'      => 'حساس به رطوبت کف و انگل‌های پوستی ساق پا',
				'common_diseases'    => 'بیماری آبله و عفونت پرهای ساق پا',
				'hygiene_tips'       => 'شستشو و گندزدایی مداوم پرهای بلند پا',
				'score_beauty'       => 10,
				'score_flight'       => 4,
				'score_strength'     => 8,
				'score_breeding'     => 9,
				'score_economic'     => 9,
				'breed_color'        => '#f39c12',
			);

			$res = $this->import_single_breed( $breed_data );
			if ( ! is_wp_error( $res ) ) {
				add_settings_error( 'pbm_messages', 'pbm_seed_ok', __( 'داده دمو نمونه شامل یک نوع نژاد، یک خاستگاه و یک نژاد با موفقیت ساخته شدند.', 'pigeon-breed-manager' ), 'updated' );
			} else {
				add_settings_error( 'pbm_messages', 'pbm_seed_err', $res->get_error_message(), 'error' );
			}
		} else {
			add_settings_error( 'pbm_messages', 'pbm_seed_exists', __( 'داده دمو قبلاً در سایت بارگذاری شده است.', 'pigeon-breed-manager' ), 'error' );
		}

		wp_redirect( admin_url( 'admin.php?page=pbm-importer' ) );
		exit;
	}

	/**
	 * Clear all pigeon breed posts
	 */
	public function handle_clear_all_breeds() {
		if ( ! isset( $_POST['pbm_clear_all_breeds'] ) ) {
			return;
		}

		if ( ! isset( $_POST['pbm_clear_nonce'] ) || ! wp_verify_nonce( $_POST['pbm_clear_nonce'], 'pbm_clear_data_nonce' ) ) {
			wp_die( __( 'اعتبارسنجی منقضی شده است.', 'pigeon-breed-manager' ) );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( __( 'شما دسترسی لازم را ندارید.', 'pigeon-breed-manager' ) );
		}

		$breeds = get_posts( array(
			'post_type'   => 'pigeon_breed',
			'numberposts' => -1,
			'post_status' => 'any',
		) );

		$del_count = 0;
		foreach ( $breeds as $breed ) {
			if ( wp_delete_post( $breed->ID, true ) ) {
				$del_count++;
			}
		}

		add_settings_error( 'pbm_messages', 'pbm_clear_ok', sprintf( __( 'تعداد %d نژاد کبوتر با موفقیت برای همیشه حذف شدند.', 'pigeon-breed-manager' ), $del_count ), 'updated' );
		wp_redirect( admin_url( 'admin.php?page=pbm-tools' ) );
		exit;
	}
}
