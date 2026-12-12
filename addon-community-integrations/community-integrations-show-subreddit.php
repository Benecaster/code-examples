<?php
// Read or set a show's subreddit from code, as the show's Community tab does

// Copy each show's subreddit from a custom field your theme already keeps.
foreach ( get_posts( [ 'post_type' => 'benecaster_show', 'numberposts' => -1 ] ) as $show ) {
    $name = (string) get_post_meta( $show->ID, 'my_theme_subreddit', true );
    if ( '' === $name ) {
        continue;
    }
    $request = new WP_REST_Request( 'PUT', "/benecaster-community-integrations/v1/shows/{$show->ID}/reddit" );
    $request->set_body_params( [ 'subreddit' => $name ] ); // "r/MyShow" or a reddit.com address works too.
    $response = rest_do_request( $request );
    if ( $response->is_error() ) {
        error_log( $response->as_error()->get_error_message() ); // Not a subreddit, or the add-on is off for the show.
    }
}
