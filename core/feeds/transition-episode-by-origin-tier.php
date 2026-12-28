<?php
// Send a different transition episode by the tier a listener came from

add_filter( 'benecaster_transition_episode', function ( ?int $episode_id, array $context ): ?int {
    if ( 42 !== $context['show_id'] || 'gold' !== $context['to_tier'] || 'up' !== $context['direction'] ) {
        return $episode_id;
    }

    // Tier they left => transition episode ID.
    $by_origin = [ 'bronze' => 1201, 'silver' => 1202 ];

    return $by_origin[ $context['from_tier'] ] ?? $episode_id;
}, 10, 2 );
