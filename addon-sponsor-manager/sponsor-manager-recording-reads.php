<?php
// Read an episode's sponsor reads as the Recording View shows them, tick one from code, and choose each read's copy

// When the last sponsor read of an episode is ticked, add a shared note for the editor.
add_action( 'benecaster_sponsor_manager_after_save_read_tick', function ( int $episode_id, int $sponsor_id, string $position, bool $done, int $show_id ): void {
    if ( ! $done ) {
        return;
    }
    $reads = rest_do_request( new WP_REST_Request( 'GET', "/benecaster-sponsor-manager/v1/shows/{$show_id}/episodes/{$episode_id}/reads" ) )->get_data()['items'] ?? [];
    if ( $reads && ! array_filter( $reads, static fn( array $r ): bool => ! $r['done'] ) ) {
        benecaster_add_episode_note( $episode_id, __( 'Every sponsor read was recorded.', 'my-plugin' ) );
    }
}, 10, 5 );
