<?php
// Limit a Podcast Workflow task to some team roles, and keep hidden tasks out of your own screen

// On one show, every new episode's "Pay the editor" task is for producers only.
add_filter( 'benecaster_podcast_workflow_plan_from_preset', function ( array $tasks, int $episode_id, int $show_id ): array {
    foreach ( $tasks as &$task ) {
        if ( 42 === $show_id && 'Pay the editor' === $task['name'] ) {
            $task['roles'] = [ 'benecaster_producer' ];
        }
    }
    return $tasks;
}, 10, 3 );
