<?php
// Read or change a show's Episode Sales products over REST

// Add episode 412 to product 7, from a script run as an administrator.
$request = new WP_REST_Request( 'GET', '/benecaster-episode-sales/v1/products/7' );
$product = rest_do_request( $request )->get_data();

$request = new WP_REST_Request( 'PUT', '/benecaster-episode-sales/v1/products/7' );
$request->set_body_params( [
    'name'        => $product['name'],
    'description' => $product['description'],
    'price_minor' => $product['price_minor'],
    'currency'    => $product['currency'],
    'episode_ids' => array_merge( $product['episode_ids'], [ 412 ] ),
] );
$response = rest_do_request( $request );
