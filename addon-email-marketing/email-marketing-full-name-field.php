<?php
// Send a listener's full name to one field on your email platform

add_filter( 'benecaster_email_marketing_contact_fields', function ( array $fields, int $user_id, int $show_id, string $context ): array {
    $first = trim( (string) get_user_meta( $user_id, 'first_name', true ) );
    $last  = trim( (string) get_user_meta( $user_id, 'last_name', true ) );
    $full  = trim( $first . ' ' . $last );

    if ( '' !== $full ) {
        $fields['FULLNAME'] = $full;
    }

    return $fields;
}, 10, 4 );
