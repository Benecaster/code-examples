<?php
// Put a show's reference archive on any page, and restyle it

// Put an introduction above the archive.
add_filter( 'benecaster_show_notes_bibliography_archive_output', function ( string $html, int $show_id, array $atts ): string {
    // The markup can differ per visitor (locked episodes): never cache it for everyone.
    return '<p class="my-archive-intro">' . esc_html__( 'Everything we have mentioned on the show.', 'my-theme' ) . '</p>' . $html;
}, 10, 3 );
