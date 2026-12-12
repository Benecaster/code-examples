<?php
// Add an idea to a show from anywhere, with no login: the capture route

// From your own server: send an idea in (the key from the Capture Ideas page).
wp_remote_post( 'https://example.com/wp-json/benecaster-content-calendar/v1/shows/12/capture', [
    'headers' => [ 'X-Benecaster-Capture-Key' => MY_CAPTURE_KEY, 'Content-Type' => 'application/json' ],
    'body'    => wp_json_encode( [ 'title' => 'Listener mailbag', 'notes' => 'Three questions about winter' ] ),
] );

// On the site: tell someone whenever an idea arrives by email.
add_action( 'benecaster_content_calendar_after_save_idea', function ( array $idea, string $context ): void {
    if ( 'capture' === $context && 'email' === $idea['source'] ) {
        my_notify( sprintf( 'New idea by email: %s', $idea['title'] ) );
    }
}, 10, 2 );
