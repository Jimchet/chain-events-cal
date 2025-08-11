<?php
/**
 * Plugin Name: Chain Events Cal
 * Description: Lightweight events plugin with Month, Week, and List views, search and filters. Shortcode: [Chain_events].
 * Version: 1.0.0
 * Author: We Are Chain
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: chain-events-cal
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'CEC_VERSION', '1.0.0' );
define( 'CEC_PATH', plugin_dir_path( __FILE__ ) );
define( 'CEC_URL', plugin_dir_url( __FILE__ ) );

require_once CEC_PATH . 'includes/helpers.php';
require_once CEC_PATH . 'includes/class-cpt.php';
require_once CEC_PATH . 'includes/class-assets.php';
require_once CEC_PATH . 'includes/class-templates.php';
require_once CEC_PATH . 'includes/class-shortcode.php';

register_activation_hook( __FILE__, function() {
    cec_register_post_type();
    cec_register_taxonomies();
    flush_rewrite_rules();
});

register_deactivation_hook( __FILE__, function() {
    flush_rewrite_rules();
});

add_action( 'init', function() {
    cec_register_post_type();
    cec_register_taxonomies();
});

add_action( 'init', function() {
    new CEC_Assets();
    new CEC_Shortcode();
    new CEC_Templates();
});
