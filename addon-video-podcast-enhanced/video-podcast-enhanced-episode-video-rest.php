<?php
// Read or set an episode's poster image and its Publish to YouTube switch from code, as the episode editor's Video tab does

// Use the episode's poster as its Open Graph image while one is set.
add_action( 'benecaster_video_podcast_enhanced_after_poster_change', function ( int $episode_id, int $poster_id ): void {
    update_post_meta( $episode_id, 'my_og_image_id', $poster_id );
}, 10, 2 );
