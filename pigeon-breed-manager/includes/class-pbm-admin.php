<?php
/**
 * Admin Panel & Submenus Management Class
 *
 * @package PigeonBreedManager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PBM_Admin {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'save_settings_action' ) );
		add_action( 'admin_init', array( $this, 'flush_permalinks_action' ) );
		add_action( 'admin_init', array( $this, 'export_demo_files_action' ) );
	}

	/**
	 * Register Admin Menu and Submenus
	 */
	public function register_admin_menu() {
		// Parent Menu: مدیریت نژادهای کبوتر
		add_menu_page(
			__( 'مدیریت نژادهای کبوتر', 'pigeon-breed-manager' ),
			__( 'مدیریت نژادهای کبوتر', 'pigeon-breed-manager' ),
			'manage_options',
			'pbm-manager',
			array( $this, 'render_dashboard_page' ),
			'dashicons-pets',
			25
		);

		// Submenu: همه نژادها
		add_submenu_page(
			'pbm-manager',
			__( 'همه نژادها', 'pigeon-breed-manager' ),
			__( 'همه نژادها', 'pigeon-breed-manager' ),
			'edit_posts',
			'edit.php?post_type=pigeon_breed'
		);

		// Submenu: افزودن نژاد جدید
		add_submenu_page(
			'pbm-manager',
			__( 'افزودن نژاد جدید', 'pigeon-breed-manager' ),
			__( 'افزودن جدید', 'pigeon-breed-manager' ),
			'edit_posts',
			'post-new.php?post_type=pigeon_breed'
		);

		// Submenu: نوع نژادها
		add_submenu_page(
			'pbm-manager',
			__( 'نوع نژادها', 'pigeon-breed-manager' ),
			__( 'نوع نژادها', 'pigeon-breed-manager' ),
			'manage_categories',
			'edit-tags.php?taxonomy=breed_type&post_type=pigeon_breed'
		);

		// Submenu: خاستگاه نژادها
		add_submenu_page(
			'pbm-manager',
			__( 'خاستگاه نژادها', 'pigeon-breed-manager' ),
			__( 'خاستگاه نژادها', 'pigeon-breed-manager' ),
			'manage_categories',
			'edit-tags.php?taxonomy=breed_origin&post_type=pigeon_breed'
		);

		// Submenu: درون‌ریزی اطلاعات
		add_submenu_page(
			'pbm-manager',
			__( 'درون‌ریزی اطلاعات', 'pigeon-breed-manager' ),
			__( 'درون‌ریزی اطلاعات', 'pigeon-breed-manager' ),
			'manage_options',
			'pbm-importer',
			array( $this, 'render_importer_page' )
		);

		// Submenu: تنظیمات افزونه
		add_submenu_page(
			'pbm-manager',
			__( 'تنظیمات افزونه', 'pigeon-breed-manager' ),
			__( 'تنظیمات افزونه', 'pigeon-breed-manager' ),
			'manage_options',
			'pbm-settings',
			array( $this, 'render_settings_page' )
		);

		// Submenu: ابزارها
		add_submenu_page(
			'pbm-manager',
			__( 'ابزارها', 'pigeon-breed-manager' ),
			__( 'ابزارها', 'pigeon-breed-manager' ),
			'manage_options',
			'pbm-tools',
			array( $this, 'render_tools_page' )
		);

		// Submenu: راهنما
		add_submenu_page(
			'pbm-manager',
			__( 'راهنما افزونه', 'pigeon-breed-manager' ),
			__( 'راهنما', 'pigeon-breed-manager' ),
			'manage_options',
			'pbm-guide',
			array( $this, 'render_guide_page' )
		);

		// Remove the first default parent submenu to avoid duplication
		remove_submenu_page( 'pbm-manager', 'pbm-manager' );
	}

	/**
	 * Dashboard page content
	 */
	public function render_dashboard_page() {
		// Fallback redirect to pigeon_breed list
		wp_redirect( admin_url( 'edit.php?post_type=pigeon_breed' ) );
		exit;
	}

	/**
	 * Render Settings Page
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( isset( $_GET['settings-updated'] ) ) {
			add_settings_error( 'pbm_messages', 'pbm_message', __( 'تنظیمات ذخیره شد.', 'pigeon-breed-manager' ), 'updated' );
		}
		if ( isset( $_GET['permalinks-flushed'] ) ) {
			add_settings_error( 'pbm_messages', 'pbm_message', __( 'پیوندهای یکتا با موفقیت بازسازی شدند.', 'pigeon-breed-manager' ), 'updated' );
		}

		settings_errors( 'pbm_messages' );
		?>
		<div class="wrap pbm-admin-wrap" style="direction: rtl;">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<form action="" method="post" style="background: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-top: 20px;">
				<?php wp_nonce_field( 'pbm_save_settings_nonce', 'pbm_settings_nonce' ); ?>

				<table class="form-table" role="presentation">
					<tbody>
						<!-- Enable Archive -->
						<tr>
							<th scope="row"><label><?php _e( 'فعال/غیرفعال کردن آرشیو نژادها', 'pigeon-breed-manager' ); ?></label></th>
							<td>
								<input type="checkbox" name="enable_archive" value="yes" <?php checked( PBM_Settings::get_option( 'enable_archive' ), 'yes' ); ?>>
								<span class="description"><?php _e( 'آیا مایل هستید صفحه آرشیو نژادها فعال باشد؟', 'pigeon-breed-manager' ); ?></span>
							</td>
						</tr>

						<!-- Archive Slug -->
						<tr>
							<th scope="row"><label for="archive_slug"><?php _e( 'نامک (Slug) آرشیو نژادها', 'pigeon-breed-manager' ); ?></label></th>
							<td>
								<input name="archive_slug" type="text" id="archive_slug" value="<?php echo esc_attr( PBM_Settings::get_option( 'archive_slug' ) ); ?>" class="regular-text">
								<p class="description"><?php _e( 'مثال: pigeon-breeds', 'pigeon-breed-manager' ); ?></p>
							</td>
						</tr>

						<!-- Breed Type Slug -->
						<tr>
							<th scope="row"><label for="breed_type_slug"><?php _e( 'نامک (Slug) نوع نژاد', 'pigeon-breed-manager' ); ?></label></th>
							<td>
								<input name="breed_type_slug" type="text" id="breed_type_slug" value="<?php echo esc_attr( PBM_Settings::get_option( 'breed_type_slug' ) ); ?>" class="regular-text">
								<p class="description"><?php _e( 'مثال: breed-type', 'pigeon-breed-manager' ); ?></p>
							</td>
						</tr>

						<!-- Breed Origin Slug -->
						<tr>
							<th scope="row"><label for="breed_origin_slug"><?php _e( 'نامک (Slug) خاستگاه نژاد', 'pigeon-breed-manager' ); ?></label></th>
							<td>
								<input name="breed_origin_slug" type="text" id="breed_origin_slug" value="<?php echo esc_attr( PBM_Settings::get_option( 'breed_origin_slug' ) ); ?>" class="regular-text">
								<p class="description"><?php _e( 'مثال: breed-origin', 'pigeon-breed-manager' ); ?></p>
							</td>
						</tr>

						<!-- Items Per Page -->
						<tr>
							<th scope="row"><label for="posts_per_page"><?php _e( 'تعداد آیتم در هر صفحه آرشیو', 'pigeon-breed-manager' ); ?></label></th>
							<td>
								<input name="posts_per_page" type="number" id="posts_per_page" value="<?php echo esc_attr( PBM_Settings::get_option( 'posts_per_page' ) ); ?>" class="small-text" min="1">
							</td>
						</tr>

						<!-- Default Layout -->
						<tr>
							<th scope="row"><label for="default_layout"><?php _e( 'حالت نمایش پیش‌فرض آرشیو', 'pigeon-breed-manager' ); ?></label></th>
							<td>
								<select name="default_layout" id="default_layout">
									<option value="grid" <?php selected( PBM_Settings::get_option( 'default_layout' ), 'grid' ); ?>><?php _e( 'گرید (شبکه‌ای)', 'pigeon-breed-manager' ); ?></option>
									<option value="list" <?php selected( PBM_Settings::get_option( 'default_layout' ), 'list' ); ?>><?php _e( 'لیست', 'pigeon-breed-manager' ); ?></option>
									<option value="card" <?php selected( PBM_Settings::get_option( 'default_layout' ), 'card' ); ?>><?php _e( 'کارت تخصصی', 'pigeon-breed-manager' ); ?></option>
								</select>
							</td>
						</tr>

						<!-- Enable Metaboxes -->
						<tr>
							<th scope="row"><label><?php _e( 'فعال‌سازی متاباکس‌های تخصصی', 'pigeon-breed-manager' ); ?></label></th>
							<td>
								<input type="checkbox" name="enable_meta_boxes" value="yes" <?php checked( PBM_Settings::get_option( 'enable_meta_boxes' ), 'yes' ); ?>>
							</td>
						</tr>

						<!-- Enable Elementor widgets -->
						<tr>
							<th scope="row"><label><?php _e( 'فعال‌سازی ویجت‌های اختصاصی المنتور', 'pigeon-breed-manager' ); ?></label></th>
							<td>
								<input type="checkbox" name="enable_elementor_widgets" value="yes" <?php checked( PBM_Settings::get_option( 'enable_elementor_widgets' ), 'yes' ); ?>>
							</td>
						</tr>

						<!-- Default Template Mode -->
						<tr>
							<th scope="row"><label for="default_template_mode"><?php _e( 'انتخاب قالب پیش‌فرض صفحات', 'pigeon-breed-manager' ); ?></label></th>
							<td>
								<select name="default_template_mode" id="default_template_mode">
									<option value="plugin" <?php selected( PBM_Settings::get_option( 'default_template_mode' ), 'plugin' ); ?>><?php _e( 'فایل‌های اختصاصی افزونه (توصیه شده)', 'pigeon-breed-manager' ); ?></option>
									<option value="theme" <?php selected( PBM_Settings::get_option( 'default_template_mode' ), 'theme' ); ?>><?php _e( 'ارث‌بری از قالب فعال وردپرس', 'pigeon-breed-manager' ); ?></option>
								</select>
							</td>
						</tr>

						<!-- Primary Color -->
						<tr>
							<th scope="row"><label for="primary_color"><?php _e( 'رنگ اصلی افزونه', 'pigeon-breed-manager' ); ?></label></th>
							<td>
								<input name="primary_color" type="text" id="primary_color" value="<?php echo esc_attr( PBM_Settings::get_option( 'primary_color' ) ); ?>" class="pbm-color-picker-input">
							</td>
						</tr>

						<!-- Secondary Color -->
						<tr>
							<th scope="row"><label for="secondary_color"><?php _e( 'رنگ ثانویه افزونه', 'pigeon-breed-manager' ); ?></label></th>
							<td>
								<input name="secondary_color" type="text" id="secondary_color" value="<?php echo esc_attr( PBM_Settings::get_option( 'secondary_color' ) ); ?>" class="pbm-color-picker-input">
							</td>
						</tr>

						<!-- Weight Unit -->
						<tr>
							<th scope="row"><label for="weight_unit"><?php _e( 'واحد وزن', 'pigeon-breed-manager' ); ?></label></th>
							<td>
								<input name="weight_unit" type="text" id="weight_unit" value="<?php echo esc_attr( PBM_Settings::get_option( 'weight_unit' ) ); ?>" class="regular-text">
								<p class="description"><?php _e( 'مثال: گرم، کیلوگرم', 'pigeon-breed-manager' ); ?></p>
							</td>
						</tr>

						<!-- Length Unit -->
						<tr>
							<th scope="row"><label for="length_unit"><?php _e( 'واحد طول/اندازه', 'pigeon-breed-manager' ); ?></label></th>
							<td>
								<input name="length_unit" type="text" id="length_unit" value="<?php echo esc_attr( PBM_Settings::get_option( 'length_unit' ) ); ?>" class="regular-text">
								<p class="description"><?php _e( 'مثال: سانتی‌متر', 'pigeon-breed-manager' ); ?></p>
							</td>
						</tr>
					</tbody>
				</table>

				<p class="submit">
					<input type="submit" name="pbm_submit_settings" id="submit" class="button button-primary" value="<?php _e( 'ذخیره تغییرات', 'pigeon-breed-manager' ); ?>">
				</p>
			</form>

			<!-- Rebuild Permalinks Action -->
			<div style="margin-top: 30px; background: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
				<h3><?php _e( 'تنظیم مجدد پیوندهای یکتا', 'pigeon-breed-manager' ); ?></h3>
				<p><?php _e( 'اگر اسلاگ‌ها را در تنظیمات بالا تغییر دادید، حتماً روی دکمه زیر کلیک کنید تا ساختار آدرس‌دهی بازسازی شده و با ارور ۴۰۴ مواجه نشوید.', 'pigeon-breed-manager' ); ?></p>
				<form action="" method="post">
					<?php wp_nonce_field( 'pbm_flush_permalinks_nonce', 'pbm_flush_nonce' ); ?>
					<input type="submit" name="pbm_flush_permalinks" class="button button-secondary" value="<?php _e( 'بازسازی پیوندهای یکتا', 'pigeon-breed-manager' ); ?>">
				</form>
			</div>
		</div>
		<?php
	}

	/**
	 * Save settings action handler
	 */
	public function save_settings_action() {
		if ( ! isset( $_POST['pbm_submit_settings'] ) ) {
			return;
		}

		if ( ! isset( $_POST['pbm_settings_nonce'] ) || ! wp_verify_nonce( $_POST['pbm_settings_nonce'], 'pbm_save_settings_nonce' ) ) {
			wp_die( __( 'اعتبارسنجی نامعتبر است.', 'pigeon-breed-manager' ) );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( __( 'شما اجازه دسترسی به این صفحه را ندارید.', 'pigeon-breed-manager' ) );
		}

		// Process and sanitize fields
		$enable_archive           = isset( $_POST['enable_archive'] ) ? 'yes' : 'no';
		$archive_slug             = sanitize_title( $_POST['archive_slug'] );
		$breed_type_slug          = sanitize_title( $_POST['breed_type_slug'] );
		$breed_origin_slug        = sanitize_title( $_POST['breed_origin_slug'] );
		$posts_per_page           = absint( $_POST['posts_per_page'] );
		$default_layout           = sanitize_text_field( $_POST['default_layout'] );
		$enable_meta_boxes        = isset( $_POST['enable_meta_boxes'] ) ? 'yes' : 'no';
		$enable_elementor_widgets = isset( $_POST['enable_elementor_widgets'] ) ? 'yes' : 'no';
		$default_template_mode    = sanitize_text_field( $_POST['default_template_mode'] );
		$primary_color            = sanitize_hex_color( $_POST['primary_color'] );
		$secondary_color          = sanitize_hex_color( $_POST['secondary_color'] );
		$weight_unit              = sanitize_text_field( $_POST['weight_unit'] );
		$length_unit              = sanitize_text_field( $_POST['length_unit'] );

		PBM_Settings::update_option( 'enable_archive', $enable_archive );
		PBM_Settings::update_option( 'archive_slug', $archive_slug );
		PBM_Settings::update_option( 'breed_type_slug', $breed_type_slug );
		PBM_Settings::update_option( 'breed_origin_slug', $breed_origin_slug );
		PBM_Settings::update_option( 'posts_per_page', $posts_per_page );
		PBM_Settings::update_option( 'default_layout', $default_layout );
		PBM_Settings::update_option( 'enable_meta_boxes', $enable_meta_boxes );
		PBM_Settings::update_option( 'enable_elementor_widgets', $enable_elementor_widgets );
		PBM_Settings::update_option( 'default_template_mode', $default_template_mode );
		PBM_Settings::update_option( 'primary_color', $primary_color );
		PBM_Settings::update_option( 'secondary_color', $secondary_color );
		PBM_Settings::update_option( 'weight_unit', $weight_unit );
		PBM_Settings::update_option( 'length_unit', $length_unit );

		// Re-register to make sure rewrite uses updated slugs
		$post_types = new PBM_Post_Types();
		$post_types->register_post_type();

		$taxonomies = new PBM_Taxonomies();
		$taxonomies->register_taxonomies();

		flush_rewrite_rules();

		wp_redirect( admin_url( 'admin.php?page=pbm-settings&settings-updated=true' ) );
		exit;
	}

	/**
	 * Flush Permalinks Action Handler
	 */
	public function flush_permalinks_action() {
		if ( ! isset( $_POST['pbm_flush_permalinks'] ) ) {
			return;
		}

		if ( ! isset( $_POST['pbm_flush_nonce'] ) || ! wp_verify_nonce( $_POST['pbm_flush_nonce'], 'pbm_flush_permalinks_nonce' ) ) {
			wp_die( __( 'اعتبارسنجی نامعتبر است.', 'pigeon-breed-manager' ) );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( __( 'شما اجازه دسترسی به این عمل را ندارید.', 'pigeon-breed-manager' ) );
		}

		// Flush rules
		$post_types = new PBM_Post_Types();
		$post_types->register_post_type();

		$taxonomies = new PBM_Taxonomies();
		$taxonomies->register_taxonomies();

		flush_rewrite_rules();

		wp_redirect( admin_url( 'admin.php?page=pbm-settings&permalinks-flushed=true' ) );
		exit;
	}

	/**
	 * Export Demo Data file logic on action trigger
	 */
	public function export_demo_files_action() {
		if ( ! isset( $_GET['action'] ) || $_GET['action'] !== 'pbm_download_demo' || ! isset( $_GET['format'] ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$format = sanitize_text_field( $_GET['format'] );

		if ( $format === 'csv' ) {
			header( 'Content-Type: text/csv; charset=utf-8' );
			header( 'Content-Disposition: attachment; filename="demo-breeds.csv"' );

			$output = fopen( 'php://output', 'w' );

			// UTF-8 BOM for Excel Farsi support
			fprintf( $output, chr( 0xEF ) . chr( 0xBB ) . chr( 0xBF ) );

			fputcsv( $output, array(
				'title', 'content', 'fa_name', 'en_name', 'scientific_name', 'origin_desc', 'history_age',
				'rarity', 'main_use', 'body_size', 'body_weight', 'head_shape', 'beak_shape', 'eye_shape',
				'eye_color', 'leg_shape', 'leg_feathered', 'common_colors', 'feather_pattern', 'key_physical',
				'calmness', 'intelligence', 'sociability', 'env_dependency', 'flight_ability', 'flight_endurance',
				'user_level', 'mating_behavior', 'parenting_behavior', 'care_difficulty', 'suitable_climate',
				'nutrition_needs', 'cage_conditions', 'sensitivities', 'common_diseases', 'hygiene_tips',
				'score_beauty', 'score_flight', 'score_strength', 'score_breeding', 'score_economic', 'breed_color',
				'breed_type', 'breed_origin'
			) );

			fputcsv( $output, array(
				'کبوتر شاهی زینتی',
				'یک کبوتر بسیار زیبا و سنگین وزن که جنبه‌های زینتی دارد.',
				'کبوتر شاهی',
				'King Pigeon',
				'Columba livia "King"',
				'آمریکا',
				'۱۰۰ سال',
				'common',
				'ornamental',
				'بزرگ',
				'۹۰۰ گرم',
				'گرد و برجسته',
				'متوسط ضخیم',
				'کروی',
				'قرمز آلبالویی',
				'قوی قرمز رنگ',
				'no',
				'سفید یکدست، نقره‌ای، سرخ',
				'ساده و بدون خط',
				'داشتن هیکل بزرگ و فرم ایستادن مغرورانه',
				'بسیار آرام و دستی',
				'متوسط',
				'بالا',
				'کم',
				'ضعیف و سنگین',
				'کمتر از ۱۰ دقیقه',
				'beginner',
				'بسیار جفت دوست و آرام',
				'والدین فوق‌العاده برای جوجه کشی',
				'easy',
				'معتدل',
				'ارزن، گندم، دانه‌های پروتئینی بالا',
				'گنجه بزرگ با ارتفاع کم',
				'حساس به چاقی و تنبلی کبد',
				'بیماری‌های مفصلی و سنگ کلیه',
				'پاکسازی منظم کف گنجه',
				'۹', '۳', '۸', '۹', '۸', '#cc3333',
				'زینتی',
				'آمریکا'
			) );
			fclose( $output );
			exit;
		} elseif ( $format === 'json' ) {
			header( 'Content-Type: application/json; charset=utf-8' );
			header( 'Content-Disposition: attachment; filename="demo-breeds.json"' );

			$data = array(
				array(
					'title'               => 'کبوتر شیرازی (زینتی شیراز)',
					'content'             => 'کبوتر شیرازی یکی از زیباترین کبوترهای سنتی ایران با اصالت شیرازی است.',
					'fa_name'             => 'کبوتر شیرازی',
					'en_name'             => 'Shirazi Pigeon',
					'scientific_name'     => 'Columba livia "Shirazi"',
					'origin_desc'         => 'ایران - شیراز',
					'history_age'         => 'بیش از ۳۰۰ سال',
					'rarity'              => 'semi-rare',
					'main_use'            => 'ornamental',
					'body_size'           => 'متوسط',
					'body_weight'         => '۴۰۰ گرم',
					'head_shape'          => 'بیضی با شیب نرم',
					'beak_shape'          => 'متوسط صورتی رنگ',
					'eye_shape'           => 'درشت و جذاب',
					'eye_color'           => 'میشی تیره',
					'leg_shape'           => 'کشیده و پردار',
					'leg_feathered'       => 'yes',
					'common_colors'       => 'زرد شیرازی، سیاه شیرازی، سرخ شیرازی',
					'feather_pattern'     => 'سینه و پشت سر رنگی، بقیه قسمت‌ها سفید',
					'key_physical'        => 'پرهای بلند روی ساق پا و ترکیب رنگ خاص بدنه',
					'calmness'            => 'آرام و باوقار',
					'intelligence'        => 'بسیار باهوش',
					'sociability'         => 'عالی',
					'env_dependency'      => 'زیاد',
					'flight_ability'      => 'متوسط',
					'flight_endurance'    => 'کم',
					'user_level'          => 'both',
					'mating_behavior'     => 'وفادار به جفت و بسیار پرشور',
					'parenting_behavior'  => 'بسیار دلسوز و جوجه دوست',
					'care_difficulty'     => 'medium',
					'suitable_climate'    => 'گرم و خشک، معتدل',
					'nutrition_needs'     => 'مخلوط دانه‌های باکیفیت و ویتامین‌ها',
					'cage_conditions'     => 'قفس تمیز و بدون رطوبت بالا',
					'sensitivities'       => 'حساسیت ساق پا به آلودگی و گل خوردن پرها',
					'common_diseases'     => 'قارچ لای پرهای پا، نیوکاسل',
					'hygiene_tips'        => 'کوتاه کردن اصولی پر پاها در زمان جوجه کشی',
					'score_beauty'        => 10,
					'score_flight'        => 5,
					'score_strength'      => 7,
					'score_breeding'      => 8,
					'score_economic'      => 9,
					'breed_color'         => '#f1c40f',
					'breed_type'          => 'زینتی',
					'breed_origin'        => 'ایران'
				)
			);
			echo json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT );
			exit;
		}
	}

	/**
	 * Render Importer Submenu Page
	 */
	public function render_importer_page() {
		?>
		<div class="wrap pbm-admin-wrap" style="direction: rtl;">
			<h1><?php _e( 'درون‌ریزی نژادهای کبوتر', 'pigeon-breed-manager' ); ?></h1>
			<p class="description"><?php _e( 'در این بخش می‌توانید لیست نژادها را از طریق فایل CSV یا JSON وارد نمایید.', 'pigeon-breed-manager' ); ?></p>

			<div class="pbm-import-box" style="background: #fff; padding: 25px; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-top: 20px;">
				<form action="" method="post" enctype="multipart/form-data" id="pbm-import-form">
					<?php wp_nonce_field( 'pbm_import_nonce', 'pbm_importer_nonce' ); ?>

					<div style="margin-bottom: 20px;">
						<label style="display: block; font-weight: bold; margin-bottom: 10px;"><?php _e( 'انتخاب فایل (CSV یا JSON):', 'pigeon-breed-manager' ); ?></label>
						<input type="file" name="pbm_import_file" id="pbm_import_file" accept=".csv,.json" required>
					</div>

					<input type="submit" name="pbm_run_import" class="button button-primary" value="<?php _e( 'شروع فرآیند درون‌ریزی', 'pigeon-breed-manager' ); ?>">
				</form>

				<div id="pbm-importer-progress" style="margin-top: 20px; display: none;">
					<div class="spinner is-active" style="float: none; margin: 0 0 10px 0;"></div>
					<p><?php _e( 'درحال بارگذاری و تحلیل فایل درون‌ریزی...', 'pigeon-breed-manager' ); ?></p>
				</div>
			</div>

			<div style="margin-top: 30px; background: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
				<h3><?php _e( 'دانلود فایل‌های نمونه', 'pigeon-breed-manager' ); ?></h3>
				<p><?php _e( 'برای درون‌ریزی صحیح اطلاعات، ساختار فایل ورودی خود را مطابق با نمونه‌های زیر تنظیم نمایید.', 'pigeon-breed-manager' ); ?></p>
				<p>
					<a href="<?php echo esc_url( admin_url( 'admin.php?action=pbm_download_demo&format=csv' ) ); ?>" class="button button-secondary"><?php _e( 'دانلود نمونه CSV', 'pigeon-breed-manager' ); ?></a>
					<a href="<?php echo esc_url( admin_url( 'admin.php?action=pbm_download_demo&format=json' ) ); ?>" class="button button-secondary"><?php _e( 'دانلود نمونه JSON', 'pigeon-breed-manager' ); ?></a>
				</p>
			</div>

			<!-- Quick Demo Seeder -->
			<div style="margin-top: 30px; background: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
				<h3><?php _e( 'نصب داده‌های دمو با یک کلیک', 'pigeon-breed-manager' ); ?></h3>
				<p><?php _e( 'با کلیک بر روی دکمه زیر، یک نمونه "نوع نژاد"، یک "خاستگاه" و یک "نژاد کبوتر" به صورت خودکار ایجاد می‌شود.', 'pigeon-breed-manager' ); ?></p>
				<form action="" method="post">
					<?php wp_nonce_field( 'pbm_seed_demo_nonce', 'pbm_seed_nonce' ); ?>
					<input type="submit" name="pbm_seed_demo" class="button button-primary" value="<?php _e( 'نصب داده دمو نمونه', 'pigeon-breed-manager' ); ?>">
				</form>
			</div>
		</div>
		<?php
	}

	/**
	 * Render Tools Page
	 */
	public function render_tools_page() {
		?>
		<div class="wrap pbm-admin-wrap" style="direction: rtl;">
			<h1><?php _e( 'ابزارهای کمکی', 'pigeon-breed-manager' ); ?></h1>
			<p class="description"><?php _e( 'ابزارهای مختلف برای مدیریت سریع‌تر اطلاعات کبوترها.', 'pigeon-breed-manager' ); ?></p>

			<div style="background: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-top: 20px;">
				<h3><?php _e( 'حذف همگانی نژادها کبوتر (پاکسازی)', 'pigeon-breed-manager' ); ?></h3>
				<p><?php _e( 'اخطار: این کار تمامی داده‌های ذخیره شده در پست تایپ کبوتر را برای همیشه حذف خواهد کرد.', 'pigeon-breed-manager' ); ?></p>
				<form action="" method="post" onsubmit="return confirm('آیا واقعا می‌خواهید تمام داده‌های نژادها را حذف کنید؟ این عمل غیرقابل بازگشت است.');">
					<?php wp_nonce_field( 'pbm_clear_data_nonce', 'pbm_clear_nonce' ); ?>
					<input type="submit" name="pbm_clear_all_breeds" class="button button-link-delete" style="color: red; text-decoration: none;" value="<?php _e( 'حذف تمام نژادهای ثبت شده کبوتر', 'pigeon-breed-manager' ); ?>">
				</form>
			</div>
		</div>
		<?php
	}

	/**
	 * Render Guide Page
	 */
	public function render_guide_page() {
		?>
		<div class="wrap pbm-admin-wrap" style="direction: rtl; max-width: 900px; line-height: 1.8;">
			<h1><?php _e( 'راهنمای جامع کار با افزونه مدیریت نژادهای کبوتر', 'pigeon-breed-manager' ); ?></h1>

			<div style="background: #fff; padding: 25px; border-radius: 5px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-top: 20px;">
				<h2>۱. معرفی افزونه</h2>
				<p>این افزونه یک بستر یکپارچه و بهینه برای راه‌اندازی بخش کبوترشناسی در سایت‌های تخصصی است. با استفاده از این افزونه شما صاحب یک پست تایپ جدید و حرفه‌ای، طبقه‌بندی‌های پویا و فیلدهای متاباکس عمیق می‌شوید.</p>

				<h2>۲. روش افزودن نژاد جدید</h2>
				<p>از منوی <strong>مدیریت نژادهای کبوتر > افزودن جدید</strong> می‌توانید وارد صفحه ارسال شوید. در این صفحه علاوه بر عنوان و متن محتوا، در پایین صفحه پنل‌های تب‌بندی شده برای وارد کردن اطلاعات فیزیکی، رفتاری، بهداشتی و امتیازات اینفوگرافی در دسترس شماست.</p>

				<h2>۳. ساختار طبقه‌بندی‌ها</h2>
				<ul>
					<li><strong>نوع نژاد (Taxonomy: breed_type):</strong> مثلاً "زینتی"، "پروازی" و غیره. شما می‌توانید رنگ شاخص، تصویر شاخص و اطلاعات تکمیلی هم برای هر نوع نژاد تعیین کنید.</li>
					<li><strong>خاستگاه نژاد (Taxonomy: breed_origin):</strong> مثلاً "ایران" یا "آلمان" که نقشه/کشور و منطقه جغرافیایی دارند.</li>
				</ul>

				<h2>۴. شورت‌کدهای افزونه</h2>
				<p>شما در هر جای سایت (سایدبار، مطالب، المنتور) می‌توانید از شورت‌کدهای زیر استفاده کنید:</p>
				<code>[pigeon_breeds]</code> - نمایش لیست یا گرید تمام نژادها کبوتر<br>
				<code>[pigeon_breed_search]</code> - نمایش فیلتر جستجوی زنده پیشرفته کبوترها<br>
				<code>[pigeon_breed_card id="POST_ID"]</code> - نمایش کارت شیک و حرفه‌ای یک نژاد خاص کبوتر<br>
				<code>[pigeon_breed_info id="POST_ID"]</code> - نمایش جدول مشخصات تخصصی یک نژاد کبوتر<br>
				<code>[pigeon_breed_types]</code> - نمایش لیست تمام نوع‌های نژاد با تعداد آیتم‌ها<br>
				<code>[pigeon_breed_origins]</code> - نمایش لیست تمام خاستگاه‌ها با آیکون و تعداد آیتم‌ها

				<h2>۵. سازگاری با Elementor</h2>
				<p>افزونه به صورت ۱۰۰٪ بومی با المنتور سازگار است. ۷ ویجت اختصاصی در پنل المنتور شما تحت نام <strong>«نژادهای کبوتر»</strong> ظاهر خواهد شد که امکان چیدمان دلخواه برای ساختار صفحات را به شما می‌دهند.</p>

				<h2>۶. درون‌ریزی اطلاعات</h2>
				<p>در صفحه <strong>درون‌ریزی اطلاعات</strong>، الگوهای آماده CSV و JSON قرار دارند. با رعایت ساختار ستون‌های این الگوها می‌توانید هزاران نژاد کبوتر را به صورت همزمان همراه با متافیلدها و تصاویر درون‌ریزی کنید.</p>

				<h2>۷. بازسازی پیوندهای یکتا (Permalinks)</h2>
				<p>هر زمان در بخش <strong>تنظیمات افزونه</strong>، پیوندها یا اسلاگ‌های آدرس‌دهی را تغییر دادید، دکمه "بازسازی پیوندهای یکتا" را کلیک کنید تا تمام آدرس‌های جدید فعال شوند.</p>
			</div>
		</div>
		<?php
	}
}
