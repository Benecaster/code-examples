<?php
// Read a show's name-your-price settings, as checkout may use them

// Show "From $5.00 a month" beside a show's join button, when it offers name-your-price monthly.
$config = function_exists( 'benecaster_nyop_subscriptions_get_show_config' )
    ? benecaster_nyop_subscriptions_get_show_config( $show_id )
    : null;
if ( null !== $config && isset( $config['periods']['monthly'] ) ) {
    $floor = (int) $config['periods']['monthly']['floor']; // Minor units, in the show's currency.
    printf( esc_html__( 'From %s a month', 'my-plugin' ), esc_html( benecaster_format_amount( $floor, $config['currency'], $show_id, 'site' ) ) );
}
