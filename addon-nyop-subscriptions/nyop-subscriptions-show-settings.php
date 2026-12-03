<?php
// Read and change a show's Name Your Price settings, and know when they change

// Note when a show starts offering name-your-price.
add_action( 'benecaster_nyop_subscriptions_after_settings_save', function ( int $show_id, ?array $new, ?array $old ): void {
    if ( null !== $new && null === $old ) {
        error_log( sprintf( 'Show %d now lets subscribers name their price on the %s tier.', $show_id, $new['tier'] ) );
    }
}, 10, 3 );
