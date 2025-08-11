<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class CEC_Shortcode {
    public function __construct() {
        add_shortcode( 'Chain_events', [ $this, 'render' ] );
    }

    public function render( $atts ) {
        $atts = shortcode_atts([
            'view'     => 'month', // month, week, list
            'category' => '',
            'search'   => '',
            'from'     => '',
            'to'       => '',
        ], $atts, 'Chain_events' );

        wp_enqueue_style('cec-css');
        wp_enqueue_script('cec-js');

        ob_start();
        $view = isset($_GET['cec_view']) ? sanitize_text_field($_GET['cec_view']) : $atts['view'];
        $view = in_array($view, ['month','week','list'], true) ? $view : 'month';

        include CEC_PATH . 'templates/filters.php';

        echo '<div class="cec-tabs">';
        $base = remove_query_arg( ['cec_view'] );
        $tabs = ['month' => __('Month','chain-events-cal'), 'week' => __('Week','chain-events-cal'), 'list' => __('List','chain-events-cal')];
        foreach ( $tabs as $slug => $label ) {
            $url = esc_url( add_query_arg( ['cec_view' => $slug], $base ) );
            $cls = $slug === $view ? 'cec-tab active' : 'cec-tab';
            echo '<a class="'.$cls.'" href="'.$url.'">'.$label.'</a>';
        }
        echo '</div>';

        if ( $view === 'list' ) {
            include CEC_PATH . 'templates/list.php';
        } elseif ( $view === 'week' ) {
            include CEC_PATH . 'templates/week.php';
        } else {
            include CEC_PATH . 'templates/month.php';
        }

        return ob_get_clean();
    }
}
