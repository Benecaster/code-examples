<?php
// Act when a deleted episode's Member Thanks log rows are removed

// Members a deleted episode thanked are eligible again: drop them from your own "already thanked" list too.
add_action( 'benecaster_podcast_workflow_after_delete_episode_thanks_log', function ( int $episode_id, int $show_id, array $user_ids, int $deleted ): void {
    my_plugin_forget_thanks( $show_id, $user_ids );
}, 10, 4 );
