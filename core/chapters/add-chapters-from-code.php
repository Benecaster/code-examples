<?php
// Add chapters to an episode from your own code

// A REST route of your own that turns a recording mark into a chapter.
add_action( 'rest_api_init', function (): void {
    register_rest_route( 'my-plugin/v1', '/episodes/(?P<id>\d+)/marks/(?P<mark>\d+)/chapter', [
        'methods'             => 'POST',
        'permission_callback' => fn( WP_REST_Request $r ) => current_user_can( 'edit_post', (int) $r['id'] ),
        'callback'            => function ( WP_REST_Request $r ) {
            $mark   = my_plugin_get_mark( (int) $r['mark'] ); // [ 'seconds' => 754, 'label' => 'Listener mail' ]
            $result = benecaster_add_episode_chapter( (int) $r['id'], $mark['seconds'], $mark['label'] );
            if ( is_wp_error( $result ) ) {
                return $result;
            }
            return [ 'position' => $result, 'chapters' => benecaster_get_episode_chapters( (int) $r['id'] ) ];
        },
    ] );
} );
