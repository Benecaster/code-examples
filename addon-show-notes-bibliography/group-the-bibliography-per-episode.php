<?php
// Group one episode's references differently

// Group the episodes in a 'Reading list' category by type, whatever the show says.
add_filter( 'benecaster_show_notes_bibliography_grouping', function ( string $grouping, int $episode_id, int $show_id, string $context ): string {
    return has_term( 'reading-list', 'category', $episode_id ) ? 'type' : $grouping;
}, 10, 4 );
