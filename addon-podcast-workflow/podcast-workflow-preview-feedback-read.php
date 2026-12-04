<?php
// Mark an episode's preview feedback read or unread, and act when it is

// Clear the producer's "new feedback" badge in your own dashboard once the team has read it all.
add_action( 'benecaster_podcast_workflow_after_set_preview_feedback_read', function ( array $feedback_ids, int $episode_id, bool $read ): void {
    if ( $read ) {
        my_plugin_mark_feedback_seen( $episode_id, $feedback_ids );
    }
}, 10, 3 );
