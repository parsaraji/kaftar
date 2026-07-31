<?php
/**
 * Custom Template Loader and Template Overriding
 *
 * @package PigeonBreedManager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PBM_Template_Loader {

	/**
	 * Constructor
	 */
	public function __construct() {
		// Override templates based on settings
		add_filter( 'template_include', array( $this, 'override_pigeon_templates' ), 99 );
	}

	/**
	 * Override pigeon_breed templates if enabled in settings
	 */
	public function override_pigeon_templates( $template ) {
		// If theme/elementor mode is selected, don't force plugin files
		if ( PBM_Settings::get_option( 'default_template_mode', 'plugin' ) !== 'plugin' ) {
			return $template;
		}

		$file = '';

		// Single Page of Pigeon Breed
		if ( is_singular( 'pigeon_breed' ) ) {
			$file = 'single-pigeon_breed.php';
		}
		// Archive of Pigeon Breed CPT
		elseif ( is_post_type_archive( 'pigeon_breed' ) ) {
			$file = 'archive-pigeon_breed.php';
		}
		// Breed Type Taxonomy
		elseif ( is_tax( 'breed_type' ) ) {
			$file = 'taxonomy-breed_type.php';
		}
		// Breed Origin Taxonomy
		elseif ( is_tax( 'breed_origin' ) ) {
			$file = 'taxonomy-breed_origin.php';
		}

		if ( $file ) {
			// First, look in the active theme directory for an override (pigeon-breed-manager/filename.php)
			$theme_file = locate_template( array( 'pigeon-breed-manager/' . $file ) );
			if ( $theme_file ) {
				return $theme_file;
			}

			// Otherwise, fall back to our plugin's template folder
			$plugin_file = PBM_PLUGIN_DIR . 'templates/' . $file;
			if ( file_exists( $plugin_file ) ) {
				return $plugin_file;
			}
		}

		return $template;
	}

	/**
	 * Render and return template part cleanly
	 *
	 * @param string $slug Template part slug.
	 * @param array  $args Variables to extract/pass.
	 * @return string HTML output.
	 */
	public static function get_template_part( $slug, $args = array() ) {
		ob_start();

		if ( ! empty( $args ) && is_array( $args ) ) {
			extract( $args );
		}

		$theme_file = locate_template( array( 'pigeon-breed-manager/parts/' . $slug . '.php' ) );
		if ( $theme_file ) {
			include $theme_file;
		} else {
			$plugin_file = PBM_PLUGIN_DIR . 'templates/parts/' . $slug . '.php';
			if ( file_exists( $plugin_file ) ) {
				include $plugin_file;
			}
		}

		return ob_get_clean();
	}
}
