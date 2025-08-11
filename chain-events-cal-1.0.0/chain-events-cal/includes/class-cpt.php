<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function cec_register_post_type() {
    $labels = [
        'name'               => __( 'Events', 'chain-events-cal' ),
        'singular_name'      => __( 'Event', 'chain-events-cal' ),
        'add_new'            => __( 'Add New', 'chain-events-cal' ),
        'add_new_item'       => __( 'Add New Event', 'chain-events-cal' ),
        'edit_item'          => __( 'Edit Event', 'chain-events-cal' ),
        'new_item'           => __( 'New Event', 'chain-events-cal' ),
        'all_items'          => __( 'All Events', 'chain-events-cal' ),
        'view_item'          => __( 'View Event', 'chain-events-cal' ),
        'search_items'       => __( 'Search Events', 'chain-events-cal' ),
        'not_found'          => __( 'No events found', 'chain-events-cal' ),
        'not_found_in_trash' => __( 'No events found in Trash', 'chain-events-cal' ),
        'menu_name'          => __( 'Events', 'chain-events-cal' )
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => [ 'slug' => 'events' ],
        'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt' ],
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-calendar-alt',
        'capability_type'    => ['chain_event','chain_events'],
        'map_meta_cap'       => true,
    ];
    register_post_type( 'chain_event', $args );

    // Meta fields registration for REST + sanitisation
    $meta_fields = [
        '_cec_short_desc'  => 'sanitize_textarea_field',
        '_cec_long_desc'   => null, // wp_kses_post on save
        '_cec_date'        => 'sanitize_text_field',
        '_cec_time'        => 'sanitize_text_field',
        '_cec_location'    => 'sanitize_text_field',
        '_cec_website'     => 'esc_url_raw',
        '_cec_tickets_url' => 'esc_url_raw',
    ];
    foreach ( $meta_fields as $key => $cb ) {
        register_post_meta( 'chain_event', $key, [
            'type'          => 'string',
            'single'        => true,
            'show_in_rest'  => true,
            'auth_callback' => function() { return current_user_can('edit_posts'); },
            'sanitize_callback' => $cb,
        ]);
    }
}

function cec_register_taxonomies() {
    register_taxonomy( 'chain_event_category', 'chain_event', [
        'label'        => __( 'Event Categories', 'chain-events-cal' ),
        'public'       => true,
        'rewrite'      => ['slug' => 'event-category'],
        'hierarchical' => true,
        'show_in_rest' => true,
    ] );
}

// Admin meta boxes
add_action( 'add_meta_boxes', function() {
    add_meta_box( 'cec_event_details', __( 'Event Details', 'chain-events-cal' ), 'cec_render_meta_box', 'chain_event', 'normal', 'high' );
});

function cec_render_meta_box( $post ) {
    wp_nonce_field( 'cec_save_meta', 'cec_meta_nonce' );
    $vals = [
        'short_desc'  => get_post_meta( $post->ID, '_cec_short_desc', true ),
        'long_desc'   => get_post_meta( $post->ID, '_cec_long_desc', true ),
        'date'        => get_post_meta( $post->ID, '_cec_date', true ),
        'time'        => get_post_meta( $post->ID, '_cec_time', true ),
        'location'    => get_post_meta( $post->ID, '_cec_location', true ),
        'website'     => get_post_meta( $post->ID, '_cec_website', true ),
        'tickets_url' => get_post_meta( $post->ID, '_cec_tickets_url', true ),
    ];
    ?>
    <style>.cec-field{margin:12px 0}.cec-field label{display:block;font-weight:600;margin-bottom:4px}.cec-field input[type="text"],.cec-field input[type="date"],.cec-field input[type="time"],.cec-field textarea{width:100%}</style>
    <div class="cec-field">
        <label for="cec_short_desc"><?php _e('Short Description','chain-events-cal'); ?></label>
        <textarea id="cec_short_desc" name="cec_short_desc" rows="2"><?php echo esc_textarea( $vals['short_desc'] ); ?></textarea>
    </div>
    <div class="cec-field">
        <label for="cec_long_desc"><?php _e('Long Description','chain-events-cal'); ?></label>
        <textarea id="cec_long_desc" name="cec_long_desc" rows="5"><?php echo esc_textarea( $vals['long_desc'] ); ?></textarea>
    </div>
    <div class="cec-field">
        <label for="cec_date"><?php _e('Date','chain-events-cal'); ?></label>
        <input type="date" id="cec_date" name="cec_date" value="<?php echo esc_attr( $vals['date'] ); ?>" />
    </div>
    <div class="cec-field">
        <label for="cec_time"><?php _e('Time','chain-events-cal'); ?></label>
        <input type="time" id="cec_time" name="cec_time" value="<?php echo esc_attr( $vals['time'] ); ?>" />
    </div>
    <div class="cec-field">
        <label for="cec_location"><?php _e('Location','chain-events-cal'); ?></label>
        <input type="text" id="cec_location" name="cec_location" value="<?php echo esc_attr( $vals['location'] ); ?>" placeholder="<?php esc_attr_e('Venue, city','chain-events-cal'); ?>" />
    </div>
    <div class="cec-field">
        <label for="cec_website"><?php _e('Website','chain-events-cal'); ?></label>
        <input type="url" id="cec_website" name="cec_website" value="<?php echo esc_attr( $vals['website'] ); ?>" placeholder="https://"/>
    </div>
    <div class="cec-field">
        <label for="cec_tickets_url"><?php _e('Tickets URL','chain-events-cal'); ?></label>
        <input type="url" id="cec_tickets_url" name="cec_tickets_url" value="<?php echo esc_attr( $vals['tickets_url'] ); ?>" placeholder="https://"/>
    </div>
    <?php
}

add_action( 'save_post_chain_event', function( $post_id ) {
    if ( ! isset( $_POST['cec_meta_nonce'] ) || ! wp_verify_nonce( $_POST['cec_meta_nonce'], 'cec_save_meta' ) ) return;
    if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $short = isset($_POST['cec_short_desc']) ? sanitize_textarea_field( $_POST['cec_short_desc'] ) : '';
    $long  = isset($_POST['cec_long_desc'])  ? wp_kses_post( $_POST['cec_long_desc'] ) : '';
    $date  = isset($_POST['cec_date'])       ? sanitize_text_field( $_POST['cec_date'] ) : '';
    $time  = isset($_POST['cec_time'])       ? sanitize_text_field( $_POST['cec_time'] ) : '';
    $loc   = isset($_POST['cec_location'])   ? sanitize_text_field( $_POST['cec_location'] ) : '';
    $web   = isset($_POST['cec_website'])    ? esc_url_raw( $_POST['cec_website'] ) : '';
    $tick  = isset($_POST['cec_tickets_url'])? esc_url_raw( $_POST['cec_tickets_url'] ) : '';

    update_post_meta( $post_id, '_cec_short_desc', $short );
    update_post_meta( $post_id, '_cec_long_desc', $long );
    update_post_meta( $post_id, '_cec_date', $date );
    update_post_meta( $post_id, '_cec_time', $time );
    update_post_meta( $post_id, '_cec_location', $loc );
    update_post_meta( $post_id, '_cec_website', $web );
    update_post_meta( $post_id, '_cec_tickets_url', $tick );
}, 10, 1 );
