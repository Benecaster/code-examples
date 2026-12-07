<?php
// Change or drop Show Notes Bibliography's affiliate disclosure for an episode

add_filter( 'benecaster_show_notes_bibliography_disclosure_text', function ( string $text, int $show_id, int $episode_id, string $context ): string {
    if ( 'email' === $context ) {
        return $text . ' ' . __( 'Thank you for supporting the show.', 'my-theme' );
    }
    return $text; // rss is cached for every listener: never vary it by visitor.
}, 10, 4 );
