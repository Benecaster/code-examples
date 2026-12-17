<?php
// Read an episode's release date as the Recording View shows it, and run code when a show switches it on or off

// Log when a show turns the release date off, e.g. because it records live.
add_action( 'benecaster_podcast_workflow_after_save_recording_release_date', function ( int $show_id, bool $shown ): void {
    if ( ! $shown ) {
        error_log( sprintf( 'Show %d no longer shows the release date in its Recording View.', $show_id ) );
    }
}, 10, 2 );
