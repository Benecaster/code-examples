<?php
// Read and change an episode's Recording View documents, and run code when they are saved

add_action( 'benecaster_podcast_workflow_after_save_recording_documents', function ( int $episode_id, array $documents, int $show_id ): void {
    // Share the episode's links with the producer's own tracker.
    foreach ( $documents as $doc ) {
        if ( 'link' === $doc['kind'] ) {
            my_plugin_track_link( $episode_id, $doc['title'], $doc['url'] );
        }
    }
}, 10, 3 );
