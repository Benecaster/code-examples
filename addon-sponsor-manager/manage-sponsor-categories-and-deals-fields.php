<?php
// Manage sponsor categories, and the deals fields on sponsors and campaigns, over REST

// Add a category from code, then file a sponsor under it.
$request = new WP_REST_Request( 'POST', '/benecaster-sponsor-manager/v1/sponsor-categories' );
$request->set_param( 'name', 'Pet Supplies' );
$category = rest_do_request( $request )->get_data();

$update = new WP_REST_Request( 'PATCH', '/benecaster-sponsor-manager/v1/sponsors/42' );
$update->set_param( 'category_id', $category['id'] );
rest_do_request( $update );

// Log every category deleted on the Sponsors screen.
add_action( 'benecaster_sponsor_manager_after_delete_category', function ( int $category_id ): void {
    error_log( "Sponsor category {$category_id} deleted." );
} );
