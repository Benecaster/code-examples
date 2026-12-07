<?php
// Change or remove Video Podcast Enhanced's Download video link on the episode page

// Call it "Download the video (MP4)" and track clicks.
add_filter( 'benecaster_video_podcast_enhanced_video_download_html', function ( string $html, int $episode_id, int $show_id, string $url ): string {
    return sprintf(
        '<div class="benecaster-episode-download"><a class="benecaster-episode-download-link" href="%s" download rel="nofollow" data-track="video-download">%s</a></div>',
        esc_url( $url ),
        esc_html__( 'Download the video (MP4)', 'my-theme' )
    );
}, 10, 4 );
