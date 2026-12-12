<?php
// Change or remove the <podcast:alternateEnclosure> Video Podcast Enhanced adds for an episode's video

// Name the rendition, and leave it out of the public feed.
add_filter( 'benecaster_video_podcast_enhanced_alternate_enclosure', function ( array $tag, int $episode_id, int $show_id, string $tier_slug ): array {
    if ( 'public' === $tier_slug ) {
        return [];
    }
    $tag['title'] = 'Video (1080p)';
    return $tag;
}, 10, 4 );
