<?php
$today = new DateTimeImmutable('now', wp_timezone());
$anchor = isset($_GET['cec_anchor']) ? sanitize_text_field($_GET['cec_anchor']) : $today->format('Y-m-d');
try { $anchor_dt = new DateTimeImmutable($anchor, wp_timezone()); } catch(Exception $e) { $anchor_dt = $today; }
$start = cec_get_week_start( $anchor_dt );
$end   = $start->modify('+6 days');

$args = cec_build_query_args([
    'from' => $start->format('Y-m-d'),
    'to'   => $end->format('Y-m-d'),
]);
$q = new WP_Query( $args );

$events_by_day = [];
if ( $q->have_posts() ) {
    while ( $q->have_posts() ) { $q->the_post();
        $dt = cec_get_event_start_dt( get_the_ID() );
        if ( $dt ) {
            $key = $dt->format('Y-m-d');
            $events_by_day[$key][] = [
                'title' => get_the_title(),
                'link'  => get_permalink(),
                'time'  => $dt->format('H:i'),
            ];
        }
    }
    wp_reset_postdata();
}

$prev = $start->modify('-7 days');
$next = $start->modify('+7 days');
echo '<div class="cec-nav">';
echo '<a href="'.esc_url( add_query_arg(['cec_view'=>'week','cec_anchor'=>$prev->format('Y-m-d')]) ).'">&laquo; '.esc_html( $prev->format('\w\e\e\k\ \o\f\ j M') ).'</a>';
echo '<strong>'.esc_html( $start->format('\W\e\e\k\ \o\f\ j M') ).'</strong>';
echo '<a href="'.esc_url( add_query_arg(['cec_view'=>'week','cec_anchor'=>$next->format('Y-m-d')]) ).'">'.esc_html( $next->format('\w\e\e\k\ \o\f\ j M') ).' &raquo;</a>';
echo '</div>';

echo '<div class="cec-week">';
for ( $i = 0; $i < 7; $i++ ) {
    $day = $start->modify("+$i days");
    $key = $day->format('Y-m-d');
    echo '<div class="day">';
    echo '<div class="date">'.esc_html( $day->format('D j M') ).'</div>';
    if ( isset( $events_by_day[$key] ) ) {
        foreach ( $events_by_day[$key] as $ev ) {
            echo '<div class="event"><a href="'.esc_url($ev['link']).'">'.esc_html($ev['title']).'</a>';
            if ( $ev['time'] && $ev['time'] !== '00:00' ) echo ' <small>'.esc_html($ev['time']).'</small>';
            echo '</div>';
        }
    }
    echo '</div>';
}
echo '</div>';
