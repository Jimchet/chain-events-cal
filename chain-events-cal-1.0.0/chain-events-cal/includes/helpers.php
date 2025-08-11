<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Return a DateTimeImmutable from event meta fields.
 */
function cec_get_event_start_dt( int $post_id ): ?DateTimeImmutable {
    $date = get_post_meta( $post_id, '_cec_date', true );
    $time = get_post_meta( $post_id, '_cec_time', true );
    if ( ! $date ) { return null; }
    $time = $time ? $time : '00:00';
    try {
        return new DateTimeImmutable( $date . ' ' . $time, wp_timezone() );
    } catch ( Exception $e ) {
        return null;
    }
}

function cec_format_dt( ?DateTimeImmutable $dt, string $format = 'j M Y, H:i' ): string {
    if ( ! $dt ) return '';
    // Display in site timezone
    return wp_date( $format, $dt->getTimestamp(), wp_timezone() );
}

function cec_is_upcoming( int $post_id ): bool {
    $dt = cec_get_event_start_dt( $post_id );
    return $dt ? $dt->getTimestamp() >= time() : false;
}

function cec_get_event_meta( int $post_id ): array {
    return [
        'short_desc'  => get_post_meta( $post_id, '_cec_short_desc', true ),
        'long_desc'   => get_post_meta( $post_id, '_cec_long_desc', true ),
        'date'        => get_post_meta( $post_id, '_cec_date', true ),
        'time'        => get_post_meta( $post_id, '_cec_time', true ),
        'location'    => get_post_meta( $post_id, '_cec_location', true ),
        'website'     => esc_url( get_post_meta( $post_id, '_cec_website', true ) ),
        'tickets_url' => esc_url( get_post_meta( $post_id, '_cec_tickets_url', true ) ),
    ];
}

function cec_current_view(): string {
    $allowed = ['month','week','list'];
    if ( isset( $_GET['cec_view'] ) && in_array( $_GET['cec_view'], $allowed, true ) ) {
        return sanitize_text_field( $_GET['cec_view'] );
    }
    return 'month';
}

function cec_get_week_start( ?DateTimeImmutable $anchor = null ): DateTimeImmutable {
    $anchor = $anchor ?: new DateTimeImmutable( 'now', wp_timezone() );
    $dow = (int) $anchor->format('N'); // 1 (Mon) - 7 (Sun)
    return $anchor->modify( '-' . ($dow - 1) . ' days' )->setTime(0,0,0);
}

function cec_build_query_args( array $atts = [] ): array {
    $defaults = [
        'post_type'      => 'chain_event',
        'posts_per_page' => -1,
        'orderby'        => 'meta_value',
        'meta_key'       => '_cec_date',
        'order'          => 'ASC',
        'post_status'    => 'publish',
        'tax_query'      => [],
        'meta_query'     => [],
        's'              => '',
    ];
    $args = wp_parse_args( $atts, $defaults );

    // Category filter
    if ( ! empty( $_GET['cec_cat'] ) ) {
        $args['tax_query'][] = [
            'taxonomy' => 'chain_event_category',
            'field'    => 'slug',
            'terms'    => sanitize_text_field( wp_unslash( $_GET['cec_cat'] ) ),
        ];
    } elseif ( ! empty( $atts['category'] ) ) {
        $args['tax_query'][] = [
            'taxonomy' => 'chain_event_category',
            'field'    => 'slug',
            'terms'    => sanitize_text_field( $atts['category'] ),
        ];
    }

    // Search
    if ( isset( $_GET['cec_q'] ) ) {
        $args['s'] = sanitize_text_field( wp_unslash( $_GET['cec_q'] ) );
    } elseif ( ! empty( $atts['search'] ) ) {
        $args['s'] = sanitize_text_field( $atts['search'] );
    }

    // Date window (from/to in Y-m-d)
    $from = isset($_GET['cec_from']) ? sanitize_text_field( $_GET['cec_from'] ) : ( $atts['from'] ?? '' );
    $to   = isset($_GET['cec_to'])   ? sanitize_text_field( $_GET['cec_to'] )   : ( $atts['to']   ?? '' );

    $date_query = [];
    if ( $from ) { $date_query['after'] = $from; }
    if ( $to )   { $date_query['before'] = $to;  }
    if ( $date_query ) {
        $date_query['inclusive'] = true;
        $args['date_query'] = [ $date_query ];
    }

    return $args;
}
