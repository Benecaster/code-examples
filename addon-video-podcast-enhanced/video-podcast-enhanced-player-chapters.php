<?php
// Choose which chapter markers Video Podcast Enhanced's player draws, and where

// Show chapter markers on archive cards too, without thumbnails to keep them light.
add_filter( 'benecaster_video_podcast_enhanced_player_chapters', function ( array $chapters, int $episode_id, int $show_id, string $context ): array {
    if ( 'card' !== $context ) {
        return $chapters;
    }
    $rows = json_decode( (string) get_post_meta( $episode_id, '_benecaster_chapters', true ), true ) ?: [];
    $out  = [];
    foreach ( $rows as $row ) {
        if ( preg_match( '/^(\d{1,3}):([0-5]\d):([0-5]\d)/', (string) ( $row['timestamp'] ?? '' ), $m ) ) {
            $out[] = [ 'start' => $m[1] * 3600 + $m[2] * 60 + $m[3], 'title' => (string) ( $row['title'] ?? '' ), 'image' => '' ];
        }
    }
    return $out;
}, 10, 4 );
