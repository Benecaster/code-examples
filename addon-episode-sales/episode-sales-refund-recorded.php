<?php
// React when a sale is refunded

// Tag a buyer in your email tool when a sale is refunded in full.
add_action( 'benecaster_episode_sales_refund_recorded', function ( array $purchase, int $product_id, string $previous ): void {
    if ( 'full' !== $purchase['refund_status'] || 'full' === $previous || $purchase['user_id'] <= 0 ) {
        return;
    }

    $user = get_userdata( $purchase['user_id'] );
    if ( $user ) {
        my_email_tool_tag( $user->user_email, 'Refunded' );
    }
}, 10, 3 );
