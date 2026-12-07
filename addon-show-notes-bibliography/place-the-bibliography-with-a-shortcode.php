<?php
// Place Show Notes Bibliography's list anywhere with [benecaster_references]

// Add a "Show all references" link under the shortcode's list on the page only.
add_filter( 'benecaster_show_notes_bibliography_references_output', function ( string $html, int $episode_id, int $show_id, string $context, array $atts ): string {
    if ( 'page' !== $context ) {
        return $html; // rss is cached for every listener: never vary it by visitor.
    }
    return $html . '<p><a href="' . esc_url( home_url( '/reading-list/' ) ) . '">' . esc_html__( 'Show all references', 'my-theme' ) . '</a></p>';
}, 10, 5 );
