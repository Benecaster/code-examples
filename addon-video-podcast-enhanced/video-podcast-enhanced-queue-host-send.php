<?php
// Send a whole catalogue's videos to the show's Vimeo or Bunny Stream account

// After matching a Patreon export to episodes: queue each episode's video for the show's host.
foreach ( $matches as $episode_id => $patreon_file_url ) {
    $queued = benecaster_video_podcast_enhanced_queue_host_send( $episode_id, $patreon_file_url, get_current_user_id() );
    if ( is_wp_error( $queued ) && 'benecaster_video_podcast_enhanced_host_on_host' !== $queued->get_error_code() ) {
        $skipped[ $episode_id ] = $queued->get_error_message(); // A reason slug, such as `youtube_source`.
    }
}
