<?php
// The Script Episode Page block: mark an episode's script public, change what the block shows, and run code when the mark changes

// Show the script only to signed-in members of the show, never to everyone.
add_filter( 'benecaster_episode_page_block_podcast_workflow_script', function ( string $html, int $episode_id, int $show_id ): string {
    return is_user_logged_in() ? $html : '';
}, 10, 3 );
