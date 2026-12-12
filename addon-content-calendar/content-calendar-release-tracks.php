<?php
// Read or change a show's Content Calendar release tracks

// Hide a show's "Patrons" track from everything that reads the tracks.
add_filter( 'benecaster_content_calendar_release_tracks', function ( array $tracks, int $show_id ): array {
    return array_values( array_filter( $tracks, fn ( array $track ): bool => 'Patrons' !== $track['name'] ) );
}, 10, 2 );
