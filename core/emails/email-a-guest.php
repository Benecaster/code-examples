<?php
// Email a guest who has no account

add_filter( 'benecaster_managed_email_types', function ( array $types ): array {
    $types[] = [
        'type'                  => 'my_plugin_guest_details',
        'label'                 => __( 'Guest recording details', 'my-plugin' ),
        'default_subject'       => __( 'Recording details for {{show_title}}', 'my-plugin' ),
        'default_template_path' => 'my-plugin-guest-details', // in a directory added with EmailRenderer::add_template_dir()
        'unsubscribable'        => false,
    ];
    return $types;
} );

$queue_id = benecaster_send_email_to_address(
    'guest@example.com',
    'my_plugin_guest_details',
    '',   // the type's default subject
    '',   // the type's default template
    [ 'show_id' => $show_id, 'recording_time' => '2027-03-04 15:00' ]
);
if ( 0 === $queue_id ) {
    // An invalid address, an unregistered type, or a filter refused it.
}
