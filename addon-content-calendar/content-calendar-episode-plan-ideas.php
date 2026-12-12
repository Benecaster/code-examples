<?php
// Plan Episode ideas over REST: tracks, anchors, Recorded, delete and restore

// Mirror each Episode idea's planned date into your own tool when it is saved.
add_action( 'benecaster_content_calendar_after_save_idea', function ( array $idea, string $context ): void {
    if ( 'episode' === $idea['type'] && in_array( $context, [ 'create', 'update', 'restore' ], true ) ) {
        my_tool_sync_idea( $idea['id'], $idea['status'], $idea['track_id'], $idea['planned_date'] );
    }
}, 10, 2 );
