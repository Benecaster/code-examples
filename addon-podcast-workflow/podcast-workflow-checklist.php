<?php
// Read or set a show's pre-publish checklist, tick its steps on an episode, and run code when either changes

// Post to the team channel once an episode's last required step is ticked.
add_action( 'benecaster_podcast_workflow_after_tick_checklist_step', function ( int $episode_id, string $step_id, bool $ticked, int $show_id ): void {
    if ( ! $ticked ) {
        return;
    }
    $steps = json_decode( (string) get_post_meta( $show_id, '_benecaster_workflow_checklist', true ), true ) ?: [];
    $ticks = json_decode( (string) get_post_meta( $episode_id, '_benecaster_workflow_checklist_ticks', true ), true ) ?: [];
    // A step can be skipped for transition episodes. It is not on their checklist, so do not wait for it.
    $is_transition = (bool) get_post_meta( $episode_id, '_benecaster_transition_episode', true );
    foreach ( $steps as $step ) {
        if ( $is_transition && ! empty( $step['skip_transition'] ) ) {
            continue;
        }
        if ( ! empty( $step['required'] ) && ! in_array( $step['id'], $ticks, true ) ) {
            return;
        }
    }
    my_plugin_notify_team( $episode_id );
}, 10, 4 );
