<?php
// Set an episode's video URL from code

// Run in your own background job, once the host reports the file is ready.
add_action( 'my_plugin_video_ready', function ( int $episode_id, string $mp4_url ): void {
    if ( ! benecaster_set_episode_video_url( $episode_id, $mp4_url ) ) {
        error_log( "Benecaster refused the video URL for episode {$episode_id}." );
    }
}, 10, 2 );

// Anyone can react to the change, wherever it came from.
add_action( 'benecaster_episode_meta_updated', function ( int $episode_id, int $show_id, array $changed ): void {
    if ( isset( $changed['_benecaster_video_url'] ) ) {
        my_plugin_note_new_video( $episode_id, $changed['_benecaster_video_url']['new'] );
    }
}, 10, 3 );
