<?php
// Give Each Show's Emails Its Own Accent Color and Logo

add_filter( 'benecaster_email_wrapper_args', function ( array $args, string $email_type, int $show_id ): array {
    $brands = [
        12 => [ 'accent_color' => '#c2410c', 'logo_url' => 'https://example.com/logos/morning-show.png' ],
        34 => [ 'accent_color' => '#047857' ], // Keeps the show's artwork in the header.
    ];
    return isset( $brands[ $show_id ] ) ? array_merge( $args, $brands[ $show_id ] ) : $args;
}, 10, 3 );
