<?php
// Choose who edits a show's Podcast Workflow plans

// Only producers edit show 42's plans. Run signed in as an administrator, e.g. `wp eval-file … --user=1`.
$request = new WP_REST_Request( 'PUT', '/benecaster-podcast-workflow/v1/shows/42/plan-editors' );
$request->set_header( 'X-WP-Nonce', wp_create_nonce( 'wp_rest' ) );
$request->set_header( 'Content-Type', 'application/json' );
$request->set_body( wp_json_encode( [ 'roles' => [ 'benecaster_producer' ] ] ) );
$response = rest_do_request( $request ); // { roles, team_roles }

// Know when a show's setting changes. $roles is null when it goes back to the default.
add_action( 'benecaster_podcast_workflow_after_save_plan_editors', function ( int $show_id, ?array $roles ): void {
    error_log( sprintf( 'Show %d plan editors: %s', $show_id, null === $roles ? 'default' : implode( ', ', $roles ) ) );
}, 10, 2 );
