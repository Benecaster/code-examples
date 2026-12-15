<?php
// Let your team use your add-on screen, show by show

benecaster_register_addon( 'benecaster-addon-my-addon', static function (): void {
    benecaster_register_capability( 'benecaster_my_addon_edit', [
        'label'  => static fn() => __( 'Edit things', 'my-addon' ),
        'add_on' => 'my-addon',
        'roles'  => [ 'producer', 'writer' ],
    ] );
} );

add_filter( 'benecaster_admin_screens', static function ( array $screens ): array {
    $screens[] = [
        'id'         => 'my-addon',
        'label'      => __( 'Things', 'my-addon' ),
        'add_on'     => 'my-addon',
        'capability' => 'benecaster_my_addon_edit',
    ];
    return $screens;
} );

add_action( 'rest_api_init', static function (): void {
    register_rest_route( 'my-addon/v1', '/shows/(?P<id>\d+)/things', [
        'methods'             => 'POST',
        'callback'            => 'my_addon_save_thing',
        'permission_callback' => static fn( WP_REST_Request $r ) => benecaster_rest_permission_team( $r, 'benecaster_my_addon_edit', absint( $r['id'] ) ),
    ] );
} );
