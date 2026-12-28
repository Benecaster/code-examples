<?php
// Move an episode for a team member without letting them publish it

register_rest_route( 'my-addon/v1', '/episodes/(?P<id>\d+)/move', [
    'methods'             => 'POST',
    'callback'            => static function ( WP_REST_Request $r ) {
        $moved = benecaster_reschedule_episode( absint( $r['id'] ), $r['publish_date'] );
        return is_wp_error( $moved ) ? $moved : [ 'moved' => true ];
    },
    'permission_callback' => static function ( WP_REST_Request $r ) {
        $episode = get_post( absint( $r['id'] ) );
        $show_id = $episode ? (int) $episode->post_parent : 0;
        $allowed = benecaster_rest_permission_team( $r, 'benecaster_reschedule_episodes', $show_id );
        if ( true !== $allowed || ! benecaster_reschedule_publishes( absint( $r['id'] ), $r['publish_date'] ) ) {
            return $allowed;
        }
        return benecaster_rest_permission_team( $r, 'benecaster_publish_episodes', $show_id );
    },
] );
