<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class CEC_Assets {
    public function __construct() {
        add_action( 'wp_enqueue_scripts', [ $this, 'frontend' ] );
    }
    public function frontend() {
        if ( is_singular() || is_post_type_archive('chain_event') ) {
            wp_register_style( 'cec-css', CEC_URL . 'assets/css/frontend.css', [], CEC_VERSION );
            wp_register_script( 'cec-js', CEC_URL . 'assets/js/frontend.js', [], CEC_VERSION, true );
        }
    }
}
