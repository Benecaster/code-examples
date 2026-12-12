<?php
// Keep the record that a person was told about a price change, through an erasure request

// Keep price-change notice records only for people in the EU, whose
// country an earlier signup step stored in user meta.
add_filter( 'benecaster_erasure_keep_price_change_notices', function ( bool $keep, int $user_id, string $email ): bool {
    if ( $user_id < 1 ) {
        return $keep;
    }
    $eu = [ 'AT', 'BE', 'DE', 'ES', 'FR', 'IE', 'IT', 'NL' /* … */ ];
    return in_array( get_user_meta( $user_id, 'my_country', true ), $eu, true );
}, 10, 3 );
