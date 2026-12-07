<?php
// Tag a listener on the show's email platform from your own code

// Tag a buyer "Multiple Purchase" on their third purchase, for a sequence on the platform.
add_action( 'my_plugin_purchase_completed', function ( int $show_id, string $email, int $purchases ): void {
    if ( 3 !== $purchases || ! function_exists( 'benecaster_email_marketing_tag' ) ) {
        return;
    }
    benecaster_email_marketing_tag( $show_id, $email, [ 'Multiple Purchase' ], [ 'One Purchase' ] );
}, 10, 3 );
