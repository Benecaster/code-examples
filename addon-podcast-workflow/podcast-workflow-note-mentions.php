<?php
// Mention a team member in a production note, and list who can be mentioned

// Add a note that mentions user 7, as the Workbench's box does.
$request = new WP_REST_Request( 'POST', '/benecaster-podcast-workflow/v1/shows/42/episodes/1234/notes' );
$request->set_body_params( [ 'content' => '@Jane Editor - Please edit out my laughing.', 'mentions' => [ 7 ] ] );
$emailed = rest_do_request( $request )->get_data()['emailed']; // [ 'Jane Editor' ] when Jane can open the Workbench.
