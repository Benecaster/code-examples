<?php
// Read a show's bibliography usage report

// The affiliate links no published episode of the show uses any more.
function my_unused_affiliate_references( int $show_id ): array {
    $request = new WP_REST_Request( 'GET', '/benecaster-show-notes-bibliography/v1/shows/' . $show_id . '/usage' );
    $request->set_param( 'orderby', 'usage_count' );
    $request->set_header( 'X-WP-Nonce', wp_create_nonce( 'wp_rest' ) );

    $response = rest_do_request( $request );
    if ( $response->is_error() ) {
        return [];
    }

    return array_values( array_filter(
        $response->get_data()['items'],
        fn ( array $item ): bool => $item['is_affiliate'] && 0 === $item['usage_count']
    ) );
}
