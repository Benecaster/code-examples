<?php
// Read one Link Health item's detail — where it ends up, since when it has been broken, its recent checks

wp_set_current_user( 1 );
$request = new WP_REST_Request( 'GET', '/benecaster-outlinks/v1/link-health/detail' );
$request->set_header( 'X-WP-Nonce', wp_create_nonce( 'wp_rest' ) );
$request->set_query_params( [ 'type' => 'site_link', 'id' => 42 ] );
$detail = rest_do_request( $request )->get_data();
if ( null !== $detail['broken_since'] ) {
    printf( "%s broken since %s (%d checks)\n", $detail['url'], $detail['broken_since'], $detail['consecutive_failures'] );
}
