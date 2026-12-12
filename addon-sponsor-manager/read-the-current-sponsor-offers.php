<?php
// Read the sponsor offers running today, as the deals page lists them

// A sidebar list of today's deals on show 42: the sponsor, its offer and its code.
foreach ( benecaster_sponsor_manager_get_current_offers( 42 ) as $sponsor ) {
    foreach ( $sponsor['offers'] as $offer ) {
        printf(
            '<li><strong>%s</strong>: %s%s</li>',
            esc_html( $sponsor['company'] ),
            esc_html( $offer['text'] ),
            '' !== $offer['code'] ? ' (' . esc_html( $offer['code'] ) . ')' : ''
        );
    }
}

// On any list that covers show 42, feature every sponsor in the "local" category:
// the deals page then shows them in its Featured row as well as under All Sponsors.
add_filter( 'benecaster_sponsor_manager_current_offers', function ( array $sponsors, array $show_ids ): array {
    if ( ! in_array( 42, $show_ids, true ) ) {
        return $sponsors;
    }
    foreach ( $sponsors as &$sponsor ) {
        if ( 'local' === ( $sponsor['category']['slug'] ?? '' ) ) {
            $sponsor['featured'] = true;
        }
    }
    unset( $sponsor );
    return $sponsors;
}, 10, 2 );
