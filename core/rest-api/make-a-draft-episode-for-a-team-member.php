<?php
// Make a draft episode from your add-on for a team member, not only an administrator

add_action( 'rest_api_init', static function (): void {
    register_rest_route( 'my-addon/v1', '/shows/(?P<show_id>\d+)/make-episode', [
        'methods'             => 'POST',
        'permission_callback' => static fn( WP_REST_Request $r ) => benecaster_rest_permission_team( $r, 'benecaster_edit_episodes', absint( $r['show_id'] ) ),
        'callback'            => static function ( WP_REST_Request $r ) {
            $episode = new WP_REST_Request( 'POST', '/benecaster/v1/episodes' );
            $episode->set_header( 'X-WP-Nonce', wp_create_nonce( 'wp_rest' ) );
            $episode->set_param( 'show_id', absint( $r['show_id'] ) );
            $episode->set_param( 'title', sanitize_text_field( (string) $r['title'] ) );
            $episode->set_param( 'post_status', 'draft' );
            return rest_do_request( $episode );
        },
    ] );
} );
