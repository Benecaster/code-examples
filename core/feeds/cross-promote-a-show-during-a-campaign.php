<?php
// Cross-promote a show during a campaign

// For good: when a cross-promotion is agreed, from an admin action or cron, never a front-end request.
$added = benecaster_add_recommended_show( $show_id, [
    'feed_url' => 'https://partner.example/feed.xml',
    'blurb'    => 'Our partner this season.',
] );
if ( is_wp_error( $added ) ) {
    error_log( $added->get_error_message() ); // e.g. "… was not added. That feed is not a podcast feed …"
}

// For a while: published until the end date, never saved to the list.
add_filter( 'benecaster_recommended_shows', function ( array $entries, int $show_id ): array {
    if ( 42 !== $show_id || time() > strtotime( '2027-03-31 23:59:59 UTC' ) ) {
        return $entries;
    }
    $entries[] = [
        'title'     => 'Partner Podcast',
        'blurb'     => 'Featured this quarter.',
        'link'      => 'https://partner.example/',
        'feed_url'  => 'https://partner.example/feed.xml',
        'feed_guid' => 'their-podcast-guid', // without one it is on the page but not in the feed's podroll
    ];
    return $entries;
}, 10, 2 );
// On 2027-04-01 a scheduled task calls do_action( 'benecaster_clear_feed_cache', 42 ).

// Reading it, e.g. for your own widget:
foreach ( benecaster_get_recommended_shows( $show_id ) as $show ) {
    printf( '<a href="%s">%s</a>', esc_url( $show['link'] ?: $show['feed_url'] ), esc_html( $show['title'] ) );
}
