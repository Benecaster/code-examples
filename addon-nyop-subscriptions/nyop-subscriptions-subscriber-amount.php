<?php
// Read what a subscriber pays on a show's name-your-price tier

// Show a "Thank you for paying $20.00 or more a month" badge on a member's profile.
$paid = function_exists( 'benecaster_nyop_subscriptions_get_subscriber_amount' )
    ? benecaster_nyop_subscriptions_get_subscriber_amount( $user_id, $show_id )
    : null;
if ( null !== $paid ) {
    $monthly = 'year' === $paid['interval'] ? intdiv( $paid['amount'], 12 ) : $paid['amount']; // Minor units.
    if ( 'USD' === $paid['currency'] && $monthly >= 2000 ) {
        printf(
            esc_html__( 'Thank you for paying %s or more a month.', 'my-plugin' ),
            esc_html( benecaster_format_amount( 2000, 'USD', $show_id, 'site' ) )
        );
    }
}
