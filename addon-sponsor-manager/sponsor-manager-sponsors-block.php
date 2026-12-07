<?php
// Style, replace or hide Sponsor Manager's Sponsors in this episode block

// Leave archived sponsors out of the Sponsors in this episode block (and every other reader).
add_filter( 'benecaster_sponsor_manager_episode_sponsors', function ( array $sponsors ): array {
    return array_values( array_filter( $sponsors, static fn( array $s ): bool => ! $s['archived'] ) );
} );

// A different heading.
add_filter( 'benecaster_episode_page_block_sponsors', function ( string $html ): string {
    return str_replace( '>Sponsors</h2>', '>Our partners</h2>', $html );
} );
