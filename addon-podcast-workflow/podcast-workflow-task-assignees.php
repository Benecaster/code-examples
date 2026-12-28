<?php
// Assign a Podcast Workflow task to a person or the episode's guest, list a person's own tasks, and run code when a task's assignee changes

// Post to your team chat when someone is given a task on an episode.
add_action( 'benecaster_podcast_workflow_after_assign_task', function ( int $episode_id, string $task_id, ?array $assignee, ?array $old, int $show_id ): void {
    if ( null === $assignee || 'user' !== $assignee['type'] ) {
        return; // Unassigned, or the episode's guest.
    }
    $user = get_userdata( $assignee['user_id'] );
    if ( $user ) {
        my_plugin_notify_chat( $show_id, sprintf( '%s has a new task on "%s".', $user->display_name, get_the_title( $episode_id ) ) );
    }
}, 10, 5 );
