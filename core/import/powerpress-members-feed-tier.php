<?php
// Give an imported PowerPress members feed its tier from a script

// wp eval-file members-feed-tier.php --user=<an administrator>
$show_id = 123;          // The Benecaster show.
$channel = 'members';    // The PowerPress channel's slug.
$tier    = 'supporters'; // The show's tier slug.

$request = new WP_REST_Request( 'POST', "/benecaster/v1/shows/{$show_id}/members-feeds" );
$request->set_param( 'channel', $channel );
$request->set_param( 'tier_slug', $tier );
$response = rest_do_request( $request );

if ( $response->is_error() ) {
    WP_CLI::error( $response->as_error()->get_error_message() );
}
$data = $response->get_data();
WP_CLI::success( sprintf( '%d given the tier, %d left as set by hand.', $data['updated'], $data['kept'] ) );
