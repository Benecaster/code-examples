<?php
// Plan Episode ideas in seasons: a track's season settings, an idea's season, and the break between seasons

// Copy each Episode idea's season into your own tool when it is saved.
add_action( 'benecaster_content_calendar_after_save_idea', function ( array $idea, string $context ): void {
    if ( 'episode' === $idea['type'] && in_array( $context, [ 'create', 'update' ], true ) ) {
        my_tool_set_season( $idea['id'], (int) $idea['season'] ); // 0: no season.
    }
}, 10, 2 );
