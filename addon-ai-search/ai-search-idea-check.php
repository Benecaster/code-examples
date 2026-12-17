<?php
// Check an episode idea against the back catalog, as the AI Search panel's Check an Idea does

// Note which past episodes each checked idea is closest to, for the team's planning board.
add_action( 'benecaster_ai_search_after_idea_check', function ( string $idea, array $show_ids, array $results ): void {
    $title = strtok( $idea, "\n" );
    $log   = (array) get_option( 'my_idea_checks', [] );
    $log[] = [ 'idea' => $title, 'closest' => array_slice( array_column( $results, 'id' ), 0, 3 ), 'at' => gmdate( 'Y-m-d H:i:s' ) ];
    update_option( 'my_idea_checks', array_slice( $log, -50 ), false );
}, 10, 3 );
