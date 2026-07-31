<?php
/**
 * Register Custom Post Type 'pigeon_breed'
 *
 * @package PigeonBreedManager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PBM_Post_Types {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_post_type' ) );
	}

	/**
	 * Register 'pigeon_breed' Custom Post Type
	 */
	public function register_post_type() {
		$slug = PBM_Settings::get_option( 'archive_slug', 'pigeon-breeds' );
		$has_archive = PBM_Settings::get_option( 'enable_archive', 'yes' ) === 'yes';

		$labels = array(
			'name'                  => _x( 'نژادهای کبوتر', 'Post Type General Name', 'pigeon-breed-manager' ),
			'singular_name'         => _x( 'نژاد کبوتر', 'Post Type Singular Name', 'pigeon-breed-manager' ),
			'menu_name'             => __( 'نژادهای کبوتر', 'pigeon-breed-manager' ),
			'name_admin_bar'        => __( 'نژاد کبوتر', 'pigeon-breed-manager' ),
			'archives'              => __( 'آرشیو نژادها', 'pigeon-breed-manager' ),
			'attributes'            => __( 'ویژگی‌های نژاد', 'pigeon-breed-manager' ),
			'parent_item_colon'     => __( 'نژاد والد:', 'pigeon-breed-manager' ),
			'all_items'             => __( 'همه نژادها', 'pigeon-breed-manager' ),
			'add_new_item'          => __( 'افزودن نژاد جدید', 'pigeon-breed-manager' ),
			'add_new'               => __( 'افزودن جدید', 'pigeon-breed-manager' ),
			'new_item'              => __( 'نژاد جدید', 'pigeon-breed-manager' ),
			'edit_item'             => __( 'ویرایش نژاد', 'pigeon-breed-manager' ),
			'update_item'           => __( 'بروزرسانی نژاد', 'pigeon-breed-manager' ),
			'view_item'             => __( 'مشاهده نژاد', 'pigeon-breed-manager' ),
			'view_items'            => __( 'مشاهده نژادها', 'pigeon-breed-manager' ),
			'search_items'          => __( 'جستجوی نژاد کبوتر', 'pigeon-breed-manager' ),
			'not_found'             => __( 'نژادی یافت نشد', 'pigeon-breed-manager' ),
			'not_found_in_trash'    => __( 'نژادی در زباله‌دان یافت نشد', 'pigeon-breed-manager' ),
			'featured_image'        => __( 'تصویر شاخص نژاد', 'pigeon-breed-manager' ),
			'set_featured_image'    => __( 'تنظیم تصویر شاخص نژad', 'pigeon-breed-manager' ),
			'remove_featured_image' => __( 'حذف تصویر شاخص', 'pigeon-breed-manager' ),
			'use_featured_image'    => __( 'استفاده به عنوان تصویر شاخص', 'pigeon-breed-manager' ),
			'insert_into_item'      => __( 'درج در نژاد', 'pigeon-breed-manager' ),
			'uploaded_to_this_item' => __( 'بارگذاری شده در این نژاد', 'pigeon-breed-manager' ),
			'items_list'            => __( 'لیست نژادها', 'pigeon-breed-manager' ),
			'items_list_navigation' => __( 'ناوبری لیست نژادها', 'pigeon-breed-manager' ),
			'filter_items_list'     => __( 'فیلتر لیست نژادها', 'pigeon-breed-manager' ),
		);

		$args = array(
			'label'                 => __( 'نژاد کبوتر', 'pigeon-breed-manager' ),
			'description'           => __( 'پست تایپ اختصاصی برای نژادهای کبوتر', 'pigeon-breed-manager' ),
			'labels'                => $labels,
			'supports'              => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'custom-fields' ),
			'taxonomies'            => array( 'breed_type', 'breed_origin' ),
			'hierarchical'          => false,
			'public'                => true,
			'show_ui'               => true,
			'show_in_menu'          => false, // Handled inside Admin menu
			'menu_position'         => 25,
			'menu_icon'             => 'dashicons-pets',
			'show_in_admin_bar'     => true,
			'show_in_nav_menus'     => true,
			'can_export'            => true,
			'has_archive'           => $has_archive ? $slug : false,
			'exclude_from_search'   => false,
			'publicly_queryable'    => true,
			'capability_type'       => 'post',
			'show_in_rest'          => true, // Required for Block Editor (Gutenberg) and REST API
			'rewrite'               => array(
				'slug'       => $slug,
				'with_front' => false,
			),
		);

		register_post_type( 'pigeon_breed', $args );
	}
}
