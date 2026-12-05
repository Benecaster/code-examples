<?php
// Add a shared note from the Recording View, save a host's private note, and run code when a private note changes

add_action( 'benecaster_podcast_workflow_after_save_private_note', function ( int $episode_id, int $user_id, array $note, int $show_id ): void {
    // Keep a host's own prep doc in step with their private note: theirs alone.
    my_plugin_sync_private_doc( $user_id, $episode_id, $note['text'] );
}, 10, 4 );
