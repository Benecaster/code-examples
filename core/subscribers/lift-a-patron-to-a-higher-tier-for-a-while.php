<?php
// Let a migrating patron keep their old tier for a while

// When an imported patron joins at a lower tier, give them their old one until the grace window closes.
$result = benecaster_lift_tier( $user_id, $show_id, 'gold', strtotime( '+30 days' ), 'my-addon' );
if ( is_wp_error( $result ) ) {
    // e.g. benecaster_tier_lift_not_higher: they already pay for gold or above.
    error_log( $result->get_error_code() );
}

// Tell them when it runs out. Core sends no email of its own.
add_action( 'benecaster_tier_lift_ended', function ( int $user_id, int $show_id, string $lifted, string $paid, string $reason, string $source ): void {
    if ( 'my-addon' !== $source || 'expired' !== $reason ) {
        return;
    }
    $user = get_userdata( $user_id );
    if ( $user ) {
        benecaster_mail( $show_id, $user->user_email, __( 'Your preview has ended', 'my-addon' ), __( 'Upgrade any time to keep listening.', 'my-addon' ) );
    }
}, 10, 6 );
