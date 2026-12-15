<?php
// Read a show's tiers with Benecaster's free-or-paying answer already applied

function my_paying_tier_names( int $show_id ): ?array {
    $response = rest_do_request(
        new WP_REST_Request( 'GET', "/benecaster-migration-wizard/v1/shows/{$show_id}/tier-free-flags" )
    );
    if ( $response->is_error() ) {
        return null; // Not an administrator, or the add-on is off for this show.
    }

    $data = $response->get_data();
    if ( ! empty( $data['unavailable'] ) ) {
        return null; // This Benecaster cannot answer: read /benecaster/v1/membership-tiers instead.
    }

    $paying = [];
    foreach ( $data['items'] as $tier ) {
        if ( 'public' === $tier['tier_slug'] ) {
            continue; // The public feed: never somewhere to put a paying person.
        }
        if ( ! $tier['is_free'] ) {
            $paying[ $tier['tier_slug'] ] = $tier['tier_name'];
        }
    }

    return $paying; // An empty array means the show has no paying tiers.
}
