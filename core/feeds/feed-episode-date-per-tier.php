<?php
// Keep the post date in every feed, or date one tier's feed differently

// Keep the post date in the public feed only; tiers keep their release dates.
add_filter( 'benecaster_feed_episode_data', function ( array $data, int $episode_id, int $show_id, string $tier_slug ): array {
    if ( 'public' === $tier_slug ) {
        $data['pub_date'] = gmdate( 'D, d M Y H:i:s +0000', (int) get_post_time( 'U', true, $episode_id ) );
    }
    return $data;
}, 10, 4 );
