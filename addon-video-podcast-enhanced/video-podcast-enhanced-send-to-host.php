<?php
// Send an episode's video to the show's Vimeo or Bunny Stream account, follow it until Video URL is set, and know when it lands or fails

// Tell the team when an episode's video is on the show's host, or could not get there.
add_action( 'benecaster_video_podcast_enhanced_after_host_send', function ( int $episode_id, string $mp4_url, string $host ): void {
    my_slack_post( sprintf( '%s is on %s: %s', get_the_title( $episode_id ), 'bunny' === $host ? 'Bunny Stream' : 'Vimeo', $mp4_url ) );
}, 10, 3 );

add_action( 'benecaster_video_podcast_enhanced_host_send_failed', function ( int $episode_id, string $reason ): void {
    my_slack_post( sprintf( 'Sending the video of %s to the host stopped (%s).', get_the_title( $episode_id ), $reason ) );
}, 10, 2 );
