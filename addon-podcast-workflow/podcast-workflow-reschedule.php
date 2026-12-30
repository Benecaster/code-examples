<?php
// React when an episode's publish date moves and someone keeps the new or the old due dates

// Tell the team chat when the old due dates are put back.
add_action( 'benecaster_podcast_workflow_after_reschedule_choice', function ( int $episode_id, string $keep, int $days, int $show_id ): void {
    if ( 'old' === $keep ) {
        my_plugin_post_to_chat( $show_id, sprintf( 'Due dates on "%s" put back by %d day(s)', get_the_title( $episode_id ), abs( $days ) ) );
    }
}, 10, 4 );
