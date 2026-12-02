<?php
// Move an episode's tier date from your own tool, and show why a move was refused

$result = benecaster_reschedule_episode( $episode_id, null, [ 'gold' => '2026-12-12 09:00:00' ] );
if ( is_wp_error( $result ) ) {
    $messages = [
        'episode_published_date_locked' => __( 'This episode is live, so its date stays.', 'my-plugin' ),
        'tier_already_unlocked'         => __( 'Gold listeners already have this episode.', 'my-plugin' ),
    ];
    echo esc_html( $messages[ $result->get_error_code() ] ?? $result->get_error_message() );
}

// Keep your own copy of the schedule in step.
add_action( 'benecaster_availability_removed', function ( int $episode_id, int $show_id, array $tier_slugs ): void {
    my_plugin_forget_dates( $episode_id, $tier_slugs );
}, 10, 3 );
