<?php
$args = cec_build_query_args( $atts );
$q = new WP_Query( $args );
echo '<div class="cec-list">';
if ( $q->have_posts() ) {
    while ( $q->have_posts() ) { $q->the_post();
        $meta = cec_get_event_meta( get_the_ID() );
        $dt   = cec_get_event_start_dt( get_the_ID() );
        echo '<article class="cec-item">';
        if ( has_post_thumbnail() ) {
            echo '<div class="cec-thumb">'; the_post_thumbnail( 'medium' ); echo '</div>';
        }
        echo '<h3><a href="'.esc_url( get_permalink() ).'">'.esc_html( get_the_title() ).'</a></h3>';
        echo '<div class="cec-meta">';
        echo esc_html( cec_format_dt( $dt, 'D j M Y, H:i' ) );
        if ( ! empty( $meta['location'] ) ) {
            echo ' &middot; ' . esc_html( $meta['location'] );
        }
        echo '</div>';
        if ( ! empty( $meta['short_desc'] ) ) {
            echo '<p>'.esc_html( $meta['short_desc'] ).'</p>';
        } else {
            the_excerpt();
        }
        if ( ! empty( $meta['tickets_url'] ) ) {
            echo '<p><a href="'.esc_url( $meta['tickets_url'] ).'" target="_blank" rel="noopener">'.esc_html__('Tickets','chain-events-cal').'</a></p>';
        }
        echo '</article>';
    }
    wp_reset_postdata();
} else {
    esc_html_e('No events found.','chain-events-cal');
}
echo '</div>';
