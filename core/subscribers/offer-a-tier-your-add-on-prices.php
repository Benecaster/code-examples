<?php
// Offer a paid tier your add-on prices, with no fixed prices of its own

// 1. Tell Benecaster you price such tiers on the shows you are switched on for.
add_filter( 'benecaster_unpriced_tier_pricing', function ( ?string $label, int $show_id ): ?string {
    return benecaster_addon_is_active( 'benecaster-addon-my-addon', $show_id )
        ? __( 'Pay What You Want', 'my-addon' )
        : $label;
}, 10, 2 );

// 2. Optionally make one from your own settings screen (an admin, with a REST nonce).
$request = new WP_REST_Request( 'POST', '/benecaster/v1/membership-tiers' );
$request->set_body_params( [
    'show_id'   => $show_id,
    'tier_name' => __( 'Pay What You Want', 'my-addon' ),
    'is_free'   => false,
    'prices'    => [],
] );
$response = rest_do_request( $request ); // 400 benecaster_tier_needs_price while step 1 does not answer for the show
