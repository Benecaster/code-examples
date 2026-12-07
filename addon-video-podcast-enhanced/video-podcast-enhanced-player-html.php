<?php
// Change or extend Video Podcast Enhanced's website video player

// Start the episode page's video muted, for a theme that autoplays it with its own script.
add_filter( 'benecaster_video_podcast_enhanced_player_html', function ( string $html, int $episode_id, int $show_id, string $context ): string {
    return 'page' === $context ? str_replace( '<video ', '<video muted ', $html ) : $html;
}, 10, 4 );
