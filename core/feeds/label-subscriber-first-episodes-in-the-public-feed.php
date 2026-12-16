<?php
// Label subscriber-first episodes in the public feed

add_filter( 'benecaster_feed_episode_data', function ( array $data, int $episode_id, int $show_id, string $tier_slug ): array {
    // The feeds that show the label: your public feed, plus any free tier you add here.
    $labeled_tiers = [ 'public' ];

    if ( ! in_array( $tier_slug, $labeled_tiers, true ) ) {
        return $data; // Subscribers see the title as you wrote it.
    }

    // Only episodes in the "Subscriber Preview" episode category are labeled.
    if ( ! has_term( 'Subscriber Preview', 'benecaster_episode_category', $episode_id ) ) {
        return $data;
    }

    $data['title'] = 'Subscriber Preview - ' . $data['title']; // <title> and <itunes:title>
    return $data;
}, 10, 4 );
