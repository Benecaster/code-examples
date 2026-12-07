<?php
// Add the video file to your feeds

// Declares xmlns:media. Core writes the declaration only on a feed whose
// body contains a <media: tag, so a feed with no video stays as it was.
add_filter( 'benecaster_feed_namespaces', function ( array $handlers ): array {
    $handlers[] = new class implements \Benecaster\Feed\Namespaces\FeedNamespaceInterface {
        public function get_xmlns(): array { return [ 'media' => 'http://search.yahoo.com/mrss/' ]; }
        public function channel_tags( int $show_id ): array { return []; }
        public function episode_tags( int $episode_id, int $show_id ): array { return []; }
    };
    return $handlers;
} );

add_filter( 'benecaster_rss_extra_item_tags', function ( array $tags, int $episode_id, int $show_id, string $tier_slug ): array {
    $url   = benecaster_get_episode_video_download_url( $episode_id, $show_id, $tier_slug );
    $video = benecaster_get_episode_video_file( $episode_id );
    if ( '' === $url || $video['file_size'] <= 0 ) {
        return $tags; // No video file, or its size is not known yet.
    }
    $attributes = [ 'url' => $url, 'fileSize' => $video['file_size'], 'type' => $video['mime_type'], 'medium' => 'video' ];
    if ( $video['duration_seconds'] > 0 ) {
        $attributes['duration'] = $video['duration_seconds'];
    }
    $tags['media:content'] = [ 'value' => '', 'attributes' => $attributes ];
    return $tags;
}, 10, 4 );
