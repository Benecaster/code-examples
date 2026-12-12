<?php
// Read a show's video host connection, connect or disconnect it from code, and know when it changes

// Tell the team in Slack when a show connects or disconnects its video host.
add_action( 'benecaster_video_podcast_enhanced_after_host_connect', function ( int $show_id, string $host ): void {
    my_slack_post( sprintf( '%s now sends its videos to %s.', get_the_title( $show_id ), 'bunny' === $host ? 'Bunny Stream' : 'Vimeo' ) );
}, 10, 2 );

add_action( 'benecaster_video_podcast_enhanced_after_host_disconnect', function ( int $show_id, string $host ): void {
    my_slack_post( sprintf( '%s was disconnected from its video host.', get_the_title( $show_id ) ) );
}, 10, 2 );
