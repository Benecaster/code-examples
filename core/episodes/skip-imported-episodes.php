<?php
// Skip imported episodes in an on-publish integration

add_action( 'transition_post_status', function ( string $new_status, string $old_status, WP_Post $post ): void {
    if ( 'publish' !== $new_status || 'publish' === $old_status || 'benecaster_episode' !== $post->post_type ) {
        return;
    }
    if ( benecaster_episode_is_imported( $post->ID ) ) {
        return; // Came from the old host: it was announced there already.
    }
    my_plugin_announce_episode( $post->ID );
}, 10, 3 );
