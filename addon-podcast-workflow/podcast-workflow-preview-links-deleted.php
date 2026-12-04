<?php
// Act when a deleted episode's preview links and feedback are removed

// Remove the copies your plugin keeps of a deleted episode's preview feedback.
add_action( 'benecaster_podcast_workflow_before_delete_episode_preview_links', function ( int $episode_id, int $show_id ): void {
    my_plugin_forget_preview_feedback( $episode_id );
}, 10, 2 );
