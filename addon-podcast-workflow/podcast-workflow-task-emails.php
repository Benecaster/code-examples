<?php
// Run code when Podcast Workflow emails a task's assignee, a guest or a late task, or stop one of those emails

// Copy late-task notices to your team chat, and stop emailing authors who asked not to be.
add_filter( 'benecaster_podcast_workflow_send_task_email', function ( bool $send, string $kind, int|string $recipient, int $episode_id, array $tasks, int $show_id ): bool {
    if ( 'late' === $kind && (int) get_post_field( 'post_author', $episode_id ) === (int) $recipient && get_user_meta( (int) $recipient, 'my_plugin_no_late_mail', true ) ) {
        return false;
    }
    return $send;
}, 10, 6 );

add_action( 'benecaster_podcast_workflow_after_send_task_email', function ( string $kind, int|string $recipient, int $episode_id, array $tasks, int $show_id, int $queue_id ): void {
    if ( 'late' === $kind ) {
        my_plugin_post_to_chat( $show_id, sprintf( '%d task(s) late on "%s"', count( $tasks ), get_the_title( $episode_id ) ) );
    }
}, 10, 6 );
