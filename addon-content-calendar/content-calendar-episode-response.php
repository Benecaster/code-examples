<?php
// Add to what the Content Calendar answers for an episode

add_filter( 'benecaster_content_calendar_episode_response', function ( array $data, array $episode ): array {
    $data['buyups'] = array_values( array_filter( $episode['tiers'], fn( $t ) => 'buyup' === $t['kind'] ) );
    return $data;
}, 10, 2 );
