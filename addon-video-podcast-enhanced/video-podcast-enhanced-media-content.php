<?php
// Change or remove the <media:content> tag Video Podcast Enhanced adds to your feeds

// Only offer the video in members' feeds, and mark it the default rendition there.
add_filter( 'benecaster_video_podcast_enhanced_media_content', function ( array $attributes, int $episode_id, int $show_id, string $tier_slug ): array {
    if ( 'public' === $tier_slug ) {
        return []; // No tag in the public feed.
    }
    $attributes['isDefault'] = 'true';
    return $attributes;
}, 10, 4 );
