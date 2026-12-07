<?php
// Link an Episode Sales product to the WooCommerce product that sells it

// Link product 7 to WooCommerce product 55, keeping everything else as it is.
$product = rest_do_request( new WP_REST_Request( 'GET', '/benecaster-episode-sales/v1/products/7' ) )->get_data();

$request = new WP_REST_Request( 'PUT', '/benecaster-episode-sales/v1/products/7' );
$request->set_body_params( [
    'name'                   => $product['name'],
    'description'            => $product['description'],
    'price_minor'            => $product['price_minor'],
    'currency'               => $product['currency'],
    'woocommerce_product_id' => 55,
] );
$response = rest_do_request( $request );
