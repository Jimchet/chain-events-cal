<?php
$today = new DateTimeImmutable('now', wp_timezone());
$year  = isset($_GET['cec_y']) ? intval($_GET['cec_y']) : intval($today->format('Y'));
$month = isset($_GET['cec_m']) ? intval($_GET['cec_m']) : intval($today->format('n'));
$first = (new DateTimeImmutable("$year-$month-01", wp_timezone()));
$start_grid = $first->modify('-' . ( (int)$first->format('N') - 1 ) . ' days'); // Monday start
$end_grid   = $start_grid->modify('+41 days'); // 6 weeks grid

$args = cec_build_query_args([
    'from' => $start_grid->format('Y-m-d'),
    'to'   => $end_grid->format('Y-m-d'),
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

$prev = $first->modify('-1 month');
$next = $first->modify('+1 month');
echo '<div class="cec-nav">';
echo '<a href="'.esc_url( add_query_arg(['cec_view'=>'month','cec_y'=>$prev->format('Y'),'cec_m'=>$prev->format('n')]) ).'">&laquo; '.esc_html( $prev->format('M Y') ).'</a>';
echo '<strong>'.esc_html( $first->format('F Y') ).'</strong>';
echo '<a href="'.esc_url( add_query_arg(['cec_view'=>'month','cec_y'=>$next->format('Y'),'cec_m'=>$next->format('n')]) ).'">'.esc_html( $next->format('M Y') ).' &raquo;</a>';
echo '</div>';

echo '<div class="cec-month">';
for ( $i = 0; $i < 42; $i++ ) {
    $day = $start_grid->modify("+$i days");
    $key = $day->format('Y-m-d');
    echo '<div class="day">';
    echo '<div class="date">'.esc_html( $day->format('D j') ).'</div>';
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
