<?php
// Move a Content Calendar idea to another show, and react when one moves

add_action( 'benecaster_content_calendar_after_move_idea', function ( array $idea, int $from_show_id ): void {
    my_log( sprintf( 'Idea "%s" moved from show %d to show %d.', $idea['title'], $from_show_id, $idea['show_id'] ) );
}, 10, 2 );
