<?php
$search_q = isset($_GET['cec_q']) ? sanitize_text_field($_GET['cec_q']) : '';
$cat_sel  = isset($_GET['cec_cat']) ? sanitize_text_field($_GET['cec_cat']) : '';
$from     = isset($_GET['cec_from']) ? sanitize_text_field($_GET['cec_from']) : '';
$to       = isset($_GET['cec_to']) ? sanitize_text_field($_GET['cec_to']) : '';
$cats = get_terms([ 'taxonomy' => 'chain_event_category', 'hide_empty' => false ]);
?>
<form class="cec-filters" method="get">
    <input type="hidden" name="cec_view" value="<?php echo esc_attr( cec_current_view() ); ?>" />
    <input type="text" name="cec_q" placeholder="<?php esc_attr_e('Search events…','chain-events-cal'); ?>" value="<?php echo esc_attr($search_q); ?>" />
    <select name="cec_cat">
        <option value=""><?php esc_html_e('All categories','chain-events-cal'); ?></option>
        <?php foreach( $cats as $cat ): ?>
            <option value="<?php echo esc_attr($cat->slug); ?>" <?php selected( $cat_sel, $cat->slug ); ?>>
                <?php echo esc_html($cat->name); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <input type="date" name="cec_from" value="<?php echo esc_attr($from); ?>" />
    <input type="date" name="cec_to" value="<?php echo esc_attr($to); ?>" />
    <button type="submit"><?php esc_html_e('Filter','chain-events-cal'); ?></button>
</form>
