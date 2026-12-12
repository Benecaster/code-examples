<?php
// Read, or change, what an episode's References tab offers from its guests' publications

// Offer only books on the References tab, never a guest's articles or papers.
add_filter( 'benecaster_show_notes_bibliography_guest_publications', function ( array $guests, int $episode_id, int $show_id ): array {
    foreach ( $guests as $i => $guest ) {
        $guests[ $i ]['publications'] = array_values( array_filter(
            $guest['publications'],
            static fn ( array $publication ): bool => 'book' === $publication['type']
        ) );
    }
    // Leave out a guest with nothing left to offer.
    return array_values( array_filter( $guests, static fn ( array $guest ): bool => [] !== $guest['publications'] ) );
}, 10, 3 );
