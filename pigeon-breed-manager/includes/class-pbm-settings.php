<?php
/**
 * Settings and Configuration Class
 *
 * @package PigeonBreedManager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PBM_Settings {

	/**
	 * Option Key for settings
	 */
	const OPTION_KEY = 'pbm_settings';

	/**
	 * Set Default Settings Options
	 */
	public static function set_defaults() {
		if ( false === get_option( self::OPTION_KEY ) ) {
			$defaults = self::get_default_options();
			update_option( self::OPTION_KEY, $defaults );
		}
	}

	/**
	 * Get Default Options Array
	 *
	 * @return array
	 */
	public static function get_default_options() {
		return array(
			'enable_archive'            => 'yes',
			'archive_slug'              => 'pigeon-breeds',
			'breed_type_slug'           => 'breed-type',
			'breed_origin_slug'         => 'breed-origin',
			'posts_per_page'            => 12,
			'default_layout'            => 'grid', // grid, list, card
			'enable_meta_boxes'         => 'yes',
			'enable_elementor_widgets'  => 'yes',
			'default_template_mode'     => 'plugin', // plugin, theme, elementor
			'primary_color'             => '#0073aa',
			'secondary_color'           => '#23282d',
			'accent_color'              => '#ffb900',
			'weight_unit'               => 'گرم',
			'length_unit'               => 'سانتی‌متر',
		);
	}

	/**
	 * Get Settings Option Value
	 *
	 * @param string $key Settings key.
	 * @param mixed  $default Default value if not set.
	 * @return mixed
	 */
	public static function get_option( $key, $default = null ) {
		$options = get_option( self::OPTION_KEY, array() );
		$defaults = self::get_default_options();

		if ( isset( $options[ $key ] ) ) {
			return $options[ $key ];
		}

		return isset( $defaults[ $key ] ) ? $defaults[ $key ] : $default;
	}

	/**
	 * Update Settings Option Value
	 *
	 * @param string $key Settings key.
	 * @param mixed  $value Settings value.
	 * @return bool
	 */
	public static function update_option( $key, $value ) {
		$options = get_option( self::OPTION_KEY, array() );
		$options[ $key ] = $value;
		return update_option( self::OPTION_KEY, $options );
	}
}
