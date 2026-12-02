<?php
// List what a show releases this month, tier dates included

$schedule = benecaster_get_episode_schedule( $show_id, wp_date( 'Y-m-01' ), wp_date( 'Y-m-t' ), [ 'publish', 'future' ] );
if ( is_wp_error( $schedule ) ) {
    return;
}
foreach ( $schedule as $episode ) {
    foreach ( $episode['tiers'] as $tier ) {
        if ( 'tier' !== $tier['kind'] || $tier['available_local'] < wp_date( 'Y-m-01 00:00:00' ) ) {
            continue; // a buy-up row, or a tier that opened before this month
        }
        printf(
            '<li>%s — %s, %s</li>',
            esc_html( $episode['title'] ),
            esc_html( $tier['name'] ),
            esc_html( wp_date( get_option( 'date_format' ), strtotime( $tier['available_utc'] . ' UTC' ) ) )
        );
    }
}
