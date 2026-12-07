<?php
// Check whether an episode is public

add_action( 'transition_post_status', function ( string $new_status, string $old_status, WP_Post $post ): void {
    if ( 'publish' !== $new_status || 'publish' === $old_status || 'benecaster_episode' !== $post->post_type ) {
        return;
    }
    // Decide now, in the request, but act later: the job re-asks, since a
    // podcaster can change the episode's access in between.
    if ( benecaster_episode_is_public( $post->ID, (int) $post->post_parent ) ) {
        as_enqueue_async_action( 'my_plugin_share_episode', [ $post->ID ] );
    }
}, 10, 3 );

add_action( 'my_plugin_share_episode', function ( int $episode_id ): void {
    if ( ! benecaster_episode_is_public( $episode_id, (int) wp_get_post_parent_id( $episode_id ) ) ) {
        return; // Made members-only since it was queued.
    }
    my_plugin_share( $episode_id );
} );
