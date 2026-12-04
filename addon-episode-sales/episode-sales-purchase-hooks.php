<?php
// React when a product is given, bought or taken away

// Tag a person in your CRM when they are given or buy an Episode Sales product.
add_action( 'benecaster_episode_sales_purchase_recorded', function ( array $purchase, int $product_id ): void {
    $user = get_userdata( $purchase['user_id'] );
    if ( $user ) {
        my_crm_tag( $user->user_email, 'bought-' . $product_id, $purchase['source'] ); // 'manual' for a gift.
    }
}, 10, 2 );
