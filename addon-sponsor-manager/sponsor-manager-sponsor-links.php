<?php
// Give a sponsor its Outlinks links, and read their clicks in the report and the Sponsors panel

// Give sponsor 7 the show's link with slug "acme" whenever it is created on show 12.
$links = rest_do_request( new WP_REST_Request( 'GET', '/benecaster-sponsor-manager/v1/shows/12/sponsors/7/links' ) )->get_data();
$acme  = array_values( array_filter( $links['redirects'], static fn( array $r ): bool => 'acme' === $r['slug'] ) );
if ( $acme ) {
    $put = new WP_REST_Request( 'PUT', '/benecaster-sponsor-manager/v1/shows/12/sponsors/7/links' );
    $put->set_body_params( [ 'ids' => array_values( array_unique( [ ...$links['selected'], $acme[0]['id'] ] ) ) ] );
    rest_do_request( $put );
}
