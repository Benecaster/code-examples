<?php
// Run your own code when the Content Calendar moves an episode's date

add_action( 'benecaster_content_calendar_after_reschedule_episode', function ( int $episode_id, array $move, int $show_id ): void {
    error_log( sprintf( 'Episode %d moved to %s on the calendar.', $episode_id, $move['date'] ) );
}, 10, 3 );
