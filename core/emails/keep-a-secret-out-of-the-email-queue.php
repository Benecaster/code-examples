<?php
// Keep a secret link out of the stored email once it is sent

add_filter( 'benecaster_managed_email_types', function ( array $types ): array {
    $types[] = [
        'type'                  => 'my_plugin_access_code',
        'label'                 => __( 'Access code', 'my-plugin' ),
        'default_subject'       => __( 'Your access code for {{show_title}}', 'my-plugin' ),
        'default_template_path' => 'my-plugin-access-code',
        'unsubscribable'        => false,
        'sensitive_body'        => true,
    ];
    return $types;
} );

// Send it the usual way; the queue does the rest.
benecaster_send_email_to_address( $email, 'my_plugin_access_code', '', '', [ 'show_id' => $show_id, 'code' => $code ] );
