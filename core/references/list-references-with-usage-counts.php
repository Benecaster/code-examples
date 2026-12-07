<?php
// List a show's references with how often each is cited

$items = benecaster_get_reference_library( $show_id, [ 'orderby' => 'usage_count' ] );

foreach ( $items as $item ) {
    $episodes = $item['usage_count'] > 0
        ? benecaster_get_episodes_citing_reference( $item['id'], [ 'limit' => 5 ] )
        : [];

    printf(
        '<tr><td>%s</td><td>%s</td><td>%s</td></tr>',
        esc_html( $item['label'] ),
        esc_html( number_format_i18n( $item['usage_count'] ) ),
        esc_html( implode( ', ', array_map( 'get_the_title', $episodes ) ) )
    );
}
