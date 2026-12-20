<?php
// Give a team member a section in The Hub from your own plugin, behind a capability of its own

add_action( 'benecaster_boot', static function (): void {
    benecaster_register_capability( 'benecaster_acme_read_briefs', [
        'label'       => static fn() => __( 'Read sponsor briefs', 'acme' ),
        'description' => static fn() => __( 'See the show\'s sponsor briefs in The Hub.', 'acme' ),
        'group'       => static fn() => __( 'Acme Briefs', 'acme' ),
        'roles'       => [ 'marketer' ],
    ] );
} );

add_filter( 'benecaster_hub_sections', static function ( array $sections ): array {
    $sections[] = [
        'id'         => 'acme-briefs',
        'label'      => __( 'Sponsor Briefs', 'acme' ),
        'capability' => 'benecaster_acme_read_briefs',
    ];
    return $sections;
} );

add_action( 'rest_api_init', static function (): void {
    register_rest_route( 'acme/v1', '/shows/(?P<show_id>\d+)/briefs', [
        'methods'             => 'GET',
        'permission_callback' => static fn( WP_REST_Request $r ) => benecaster_rest_permission_team( $r, 'benecaster_acme_read_briefs', absint( $r['show_id'] ) ),
        'callback'            => static fn( WP_REST_Request $r ) => acme_briefs_for( absint( $r['show_id'] ) ),
    ] );
} );
