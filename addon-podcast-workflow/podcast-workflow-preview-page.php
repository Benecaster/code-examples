<?php
// Style or extend the preview page, and act when a recipient sends feedback

// Tell the producer's channel the moment a reviewer leaves timed feedback.
add_action( 'benecaster_podcast_workflow_after_submit_preview_feedback', function ( int $feedback_id, int $link_id, int $episode_id, array $feedback ): void {
    if ( '' === $feedback['timestamp_reference'] ) {
        return;
    }
    my_plugin_post_to_channel( sprintf( 'Feedback on “%s” at %s: %s', get_the_title( $episode_id ), $feedback['timestamp_reference'], $feedback['feedback_text'] ) );
}, 10, 4 );
