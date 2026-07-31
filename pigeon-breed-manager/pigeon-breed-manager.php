<?php
/**
 * Plugin Name: Pigeon Breed Manager (مدیریت نژادهای کبوتر)
 * Plugin URI: https://example.com/pigeon-breed-manager
 * Description: یک سیستم کامل، منظم و قابل توسعه برای مدیریت، نمایش، دسته‌بندی، درون‌ریزی و طراحی صفحات مربوط به نژادهای کبوتر سازگار با المنتور.
 * Version: 1.0.0
 * Author: Jules
 * Author URI: https://example.com
 * License: GPL2
 * Text Domain: pigeon-breed-manager
 * Domain Path: /languages
 * Requires PHP: 8.1
 * Requires at least: 6.9
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Define plugin constants
define( 'PBM_VERSION', '1.0.0' );
define( 'PBM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'PBM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'PBM_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// Include the autoloader/loader class
require_once PBM_PLUGIN_DIR . 'includes/class-pbm-loader.php';

/**
 * Run the plugin on plugins_loaded hook.
 */
function pbm_run_manager() {
	$plugin = PBM_Loader::get_instance();
	$plugin->run();
}
add_action( 'plugins_loaded', 'pbm_run_manager' );

/**
 * Activation Hook
 */
register_activation_hook( __FILE__, 'pbm_activate_plugin' );
function pbm_activate_plugin() {
	// Trigger default options setup
	require_once PBM_PLUGIN_DIR . 'includes/class-pbm-settings.php';
	PBM_Settings::set_defaults();

	// Register post types and taxonomies early to enable flushing rewrite rules
	require_once PBM_PLUGIN_DIR . 'includes/class-pbm-post-types.php';
	require_once PBM_PLUGIN_DIR . 'includes/class-pbm-taxonomies.php';

	$post_types = new PBM_Post_Types();
	$post_types->register_post_type();

	$taxonomies = new PBM_Taxonomies();
	$taxonomies->register_taxonomies();

	// Flush rewrite rules
	flush_rewrite_rules();
}

/**
 * Deactivation Hook
 */
register_deactivation_hook( __FILE__, 'pbm_deactivate_plugin' );
function pbm_deactivate_plugin() {
	flush_rewrite_rules();
}
