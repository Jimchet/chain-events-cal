<?php
get_header();
while ( have_posts() ) : the_post();
$meta = cec_get_event_meta( get_the_ID() );
$dt   = cec_get_event_start_dt( get_the_ID() );
?>
<main class="cec-single wrapper" style="max-width:800px;margin:40px auto;padding:0 16px">
    <article <?php post_class(); ?>>
        <header>
            <h1><?php the_title(); ?></h1>
            <div class="cec-meta">
                <?php echo esc_html( cec_format_dt( $dt, 'l j F Y, H:i' ) ); ?>
                <?php if ( ! empty( $meta['location'] ) ) echo ' &middot; ' . esc_html( $meta['location'] ); ?>
            </div>
        </header>
        <?php if ( has_post_thumbnail() ) { the_post_thumbnail('large'); } ?>
        <div class="entry-content">
            <?php if ( ! empty( $meta['long_desc'] ) ) echo wpautop( wp_kses_post( $meta['long_desc'] ) ); else the_content(); ?>
            <p style="margin-top:1em">
                <?php if ( ! empty( $meta['website'] ) ): ?>
                    <a href="<?php echo esc_url( $meta['website'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e('Event website','chain-events-cal'); ?></a>
                <?php endif; ?>
                <?php if ( ! empty( $meta['tickets_url'] ) ): ?>
                    &nbsp;|&nbsp;
                    <a href="<?php echo esc_url( $meta['tickets_url'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e('Buy tickets','chain-events-cal'); ?></a>
                <?php endif; ?>
            </p>
        </div>
    </article>
</main>
<?php
endwhile;
get_footer();
