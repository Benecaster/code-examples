<?php
// Make a draft episode from an Episode idea, and react when one is made

// Tag every episode made from the episode plan.
add_action( 'benecaster_content_calendar_after_save_idea', function ( array $idea, string $context ): void {
    if ( 'episode' === $context && $idea['episode_id'] > 0 ) {
        update_post_meta( $idea['episode_id'], '_my_addon_from_idea', $idea['id'] );
    }
}, 10, 2 );
