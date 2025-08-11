<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class CEC_Templates {
    public function __construct() {
        add_filter( 'template_include', [ $this, 'load_single_template' ] );
    }

    public function load_single_template( $template ) {
        if ( is_singular( 'chain_event' ) ) {
            $tpl = CEC_PATH . 'templates/single-event.php';
            if ( file_exists( $tpl ) ) return $tpl;
        }
        return $template;
    }
}
