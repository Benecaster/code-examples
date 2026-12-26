<?php
// Tell your team, or another system, when a show's paid memberships have finished winding down

add_action( 'benecaster_membership_wind_down_finished', function ( int $show_id, int $wind_down_id, string $phase, array $counts ): void {
    if ( 'wind_down' !== $phase ) {
        return;
    }
    // benecaster_mail() queues through Benecaster, so a copy of the site sends nothing.
    benecaster_mail(
        $show_id,
        get_option( 'admin_email' ),
        sprintf( 'Paid memberships on %s are winding down', get_the_title( $show_id ) ),
        sprintf(
            "%d subscriptions will end at their period end. %d were left alone. %d failed: retry them on Memberships → Tiers.",
            $counts['ending'] ?? 0,
            $counts['skipped'] ?? 0,
            $counts['failed'] ?? 0
        )
    );
}, 10, 4 );
