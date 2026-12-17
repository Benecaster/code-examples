<?php
// List sponsors: the sponsor directory and the benecaster_sponsors shortcode

// Featured partners first in the directory and the shortcode.
add_filter( 'benecaster_sponsor_manager_sponsor_directory_data', function ( array $directory ): array {
    usort( $directory['sponsors'], fn( array $a, array $b ): int => (int) $b['offer_running'] <=> (int) $a['offer_running'] );
    return $directory;
} );
