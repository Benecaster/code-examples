<?php
// Know when an episode goes to YouTube, change its title or description first, mark an episode as already on YouTube, or queue a catalogue

// Put the show's name before the YouTube title, and post the link to Slack when it is up.
add_filter( 'benecaster_video_podcast_enhanced_youtube_video_resource', function ( array $resource, int $episode_id, int $show_id ): array {
    $show = str_replace( [ '<', '>' ], '', wp_strip_all_tags( get_the_title( $show_id ) ) );
    $resource['snippet']['title'] = mb_substr( $show . ': ' . $resource['snippet']['title'], 0, 100 );
    return $resource;
}, 10, 3 );

add_action( 'benecaster_video_podcast_enhanced_after_youtube_upload', function ( int $episode_id, string $video_id ): void {
    my_slack_post( get_the_title( $episode_id ) . ' is on YouTube: https://www.youtube.com/watch?v=' . $video_id );
}, 10, 2 );

// An importer marking an episode it made from a video already on YouTube.
update_post_meta( $episode_id, '_benecaster_vpe_youtube_video_id', $youtube_video_id );
