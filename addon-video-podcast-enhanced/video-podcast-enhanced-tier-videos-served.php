<?php
// Work with the tier videos Video Podcast Enhanced serves: sign or rewrite a tier's file, and read which tier's file a download served

// Sign every video address the website or a download hands out — tier files included,
// because Video Podcast Enhanced picks the tier's file first, at priority 5.
add_filter( 'benecaster_episode_video_url', function ( string $url, int $episode_id, int $show_id, ?string $tier_slug = null ): string {
    return '' === $url ? $url : my_cdn_sign( $url, HOUR_IN_SECONDS );
}, 10, 4 );
