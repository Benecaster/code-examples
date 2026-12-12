<?php
// Send different content to name-your-price members by the amount they pay

// {{nyop_patron}} is "yes" for name-your-price members paying $20.00 a month or more
// ($240.00 a year or more), and empty for everyone else. In the Email Editor, show a
// block such as "Your patron bonus episode is below" only when {{nyop_patron}} is filled.
add_filter( 'benecaster_email_merge_tag_catalog', function ( array $catalog ): array {
    $catalog['nyop_patron'] = [
        'label'       => __( 'Name-your-price patron', 'my-plugin' ),
        'description' => __( '“yes” for members who chose to pay $20.00 a month or more.', 'my-plugin' ),
        'types'       => [],
        'sample'      => 'yes',
        'kind'        => 'text',
    ];
    return $catalog;
} );

add_filter( 'benecaster_email_merge_tags', function ( array $tags, string $type, ?int $user_id, ?int $show_id ): array {
    $tags['nyop_patron'] = '';
    if ( ! $user_id || ! $show_id || ! function_exists( 'benecaster_nyop_subscriptions_get_subscriber_amount' ) ) {
        return $tags;
    }
    $paid = benecaster_nyop_subscriptions_get_subscriber_amount( $user_id, $show_id );
    if ( null === $paid || 'USD' !== $paid['currency'] ) {
        return $tags; // Not a name-your-price member here, the add-on is off for this show, or another currency.
    }
    $monthly = 'year' === $paid['interval'] ? intdiv( $paid['amount'], 12 ) : $paid['amount']; // Minor units.
    if ( $monthly >= 2000 ) {
        $tags['nyop_patron'] = 'yes';
    }
    return $tags;
}, 20, 4 );
