<?php
// Assign a calendar item or idea to someone, and react when it changes

// Tell your own system whenever someone is given an item on the calendar.
add_action( 'benecaster_content_calendar_after_assign', function ( string $kind, array $record, int $previous, string $context ): void {
    if ( 'item' === $kind && (int) $record['assignee_id'] > 0 ) {
        my_addon_notify( (int) $record['assignee_id'], (string) $record['title'], (int) $record['show_id'] );
    }
}, 10, 4 );
