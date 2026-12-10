<?php
// Offer, or stop offering, one payment method to your audience

// Cards, wallets and Link only on show 42: no bank debits, no Klarna.
add_filter( 'benecaster_allowed_payment_method_types', function ( array $types, int $show_id ): array {
    if ( 42 !== $show_id ) {
        return $types;
    }
    return array_values( array_intersect( $types, [ 'card', 'link' ] ) );
}, 10, 2 );
