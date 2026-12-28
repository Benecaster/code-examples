<?php
// Tell a cross-promoted podcast from a paying sponsor, set one up from code, and read its campaigns and report

// List only the paying sponsors on an episode, leaving out the podcasts it cross-promotes.
function my_paying_sponsors( int $episode_id ): array {
    if ( ! function_exists( 'benecaster_sponsor_manager_get_episode_sponsors' ) ) {
        return [];
    }

    return array_values( array_filter(
        benecaster_sponsor_manager_get_episode_sponsors( $episode_id ),
        static fn( array $s ): bool => 'podcast' !== ( $s['type'] ?? 'sponsor' )
    ) );
}

// Set up show 40 as a podcast that show 12 cross-promotes, with its artwork as the logo.
// Run it as an administrator, from an admin action or WP-CLI: it may download the artwork.
function my_cross_promote_night_owls(): int {
    $request = new WP_REST_Request( 'POST', '/benecaster-sponsor-manager/v1/sponsors' );
    $request->set_body_params( [
        'type'            => 'podcast',
        'from_show_id'    => 12,
        'podcast_show_id' => 40,
        'company'         => 'Night Owls',
        'description'     => 'Late-night conversation.',
    ] );
    $response = rest_do_request( $request );

    return $response->is_error() ? 0 : (int) $response->get_data()['id'];
}
