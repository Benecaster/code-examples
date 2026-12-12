<?php
// Read or change a show's YouTube settings from code, and know when its channel is connected or disconnected

// Tell the team in Slack when a show connects or loses its YouTube channel.
add_action( 'benecaster_video_podcast_enhanced_after_youtube_connect', function ( int $show_id, string $channel_id ): void {
    my_slack_post( sprintf( '%s is now publishing to YouTube channel %s.', get_the_title( $show_id ), $channel_id ) );
}, 10, 2 );

add_action( 'benecaster_video_podcast_enhanced_after_youtube_disconnect', function ( int $show_id, string $channel_id, bool $revoked ): void {
    my_slack_post( sprintf( '%s was disconnected from YouTube%s.', get_the_title( $show_id ), $revoked ? '' : ' (Google did not confirm; remove the app in the Google account)' ) );
}, 10, 3 );
