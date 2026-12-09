<?php
// Log a sale on the buyer's CRM record

add_action( 'my_shop_sale_recorded', function ( int $order_id ): void {
    $order = my_shop_order( $order_id );
    if ( $order->is_refund || $order->is_gift ) {
        return; // Never a refund or a manual gift.
    }

    benecaster_crm_log_purchase( $order->buyer_email, $order->show_id, [
        'product'  => $order->product_name,      // as the buyer saw it
        'amount'   => $order->total_minor,       // minor units: 300 = USD 3.00
        'currency' => $order->currency,          // ISO 4217
        'source'   => 'woocommerce',
        'ref'      => $order_id,                 // one per sale: keeps two equal sales apart
    ] );
} );
