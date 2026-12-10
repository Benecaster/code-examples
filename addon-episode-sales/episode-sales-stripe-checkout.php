<?php
// Sell through the show's own Stripe: the checkout route and the sale's ledger rows

// On the server, a Stripe sale is a ledger row like any other: react to it with the purchase action.
add_action( 'benecaster_episode_sales_purchase_recorded', function ( array $purchase, int $product_id ): void {
    if ( 'native' === $purchase['source'] ) {
        // $purchase['external_ref'] is the PaymentIntent ID; amount_minor is before tax.
    }
}, 10, 2 );
