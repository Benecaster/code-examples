<?php
// Let your team change your add-on's settings for a show

benecaster_register_addon( 'benecaster-addon-my-addon', static function (): void {
    benecaster_register_capability( 'benecaster_my_addon_settings', [
        'label'  => static fn() => __( 'Change My Add-on settings', 'my-addon' ),
        'add_on' => 'my-addon',
        'roles'  => [ 'producer' ],
    ] );
} );

add_filter( 'benecaster_show_settings_pages', static function ( array $pages, int $show_id ): array {
    $pages[] = [
        'id'         => 'my-addon',
        'label'      => __( 'My Add-on', 'my-addon' ),
        'add_on'     => 'benecaster-addon-my-addon',
        'capability' => 'benecaster_my_addon_settings',
    ];
    return $pages;
}, 10, 2 );

register_rest_route( 'my-addon/v1', '/shows/(?P<id>\d+)/settings', [
    'methods'             => 'PUT',
    'callback'            => 'my_addon_save_settings',
    'permission_callback' => static fn( WP_REST_Request $r ) => benecaster_rest_permission_team( $r, 'benecaster_my_addon_settings', absint( $r['id'] ) ),
] );
