<?php
// Stop an episode publishing until it is ready

add_filter( 'benecaster_episode_publish_check', function ( $allowed, int $episode_id, array $context ) {
    if ( is_wp_error( $allowed ) || 0 === $episode_id ) {
        return $allowed; // Someone refused already, or the episode is brand new.
    }
    $open = my_plugin_open_steps( $episode_id ); // e.g. [ 'Mix', 'Show notes' ]
    if ( [] === $open ) {
        return $allowed;
    }
    if ( $context['override'] ) {
        my_plugin_log_override( $episode_id, $context['user_id'] );
    }
    // Keep returning the refusal under an override: Benecaster records it as what was overridden.
    return new WP_Error(
        'my_plugin_steps_open',
        sprintf( __( 'Finish these steps first: %s', 'my-plugin' ), implode( ', ', $open ) )
    );
}, 10, 3 );

// A scheduled episode your check refused is now a draft, with its date kept.
add_action( 'benecaster_episode_publish_held', function ( int $episode_id, WP_Error $refusal ): void {
    my_plugin_mark_held( $episode_id );
}, 10, 2 );
