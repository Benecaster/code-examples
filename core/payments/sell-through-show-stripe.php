<?php
// Sell through the show's own Stripe

// 1. Your checkout endpoint: start the charge and give the browser what Stripe.js needs.
//    Collect the billing address first (Stripe's Address Element): a taxed sale needs it.
$charge = benecaster_create_one_time_charge( $show_id, 900, benecaster_get_show_currency( $show_id ), 'episode_sale',
    [ 'product_id' => (string) $product_id, 'buyer_id' => (string) $user_id ],
    [ 'tax_code' => 'txcd_10401100', 'address' => $billing_address, 'idempotency_key' => 'order-' . $order_id ]
);
if ( is_wp_error( $charge ) ) {
    return $charge; // benecaster_tax_location_invalid: ask the buyer to check the address.
}
// Show $charge['amount'] (tax included when $charge['taxed']) before the buyer pays.
return [ 'clientSecret' => $charge['client_secret'], 'publishableKey' => $charge['publishable_key'],
    'subtotal' => $charge['subtotal'], 'tax' => $charge['tax'], 'total' => $charge['amount'] ];

// 2. The webhook: the purpose routes the event to you, never to Benecaster's donations.
add_filter( 'benecaster_stripe_webhook_handlers', function ( array $handlers ): array {
    $handlers['payment_intent.succeeded:episode_sale'] = static function ( \Stripe\Event $event ): ?\WP_Error {
        $intent = $event->data->object;
        $show   = (int) $intent->metadata['benecaster_show_id'];
        if ( ! benecaster_stripe_event_may_touch_show( $show ) ) {
            return null; // Another show's Stripe account sent it: acknowledge, record nothing.
        }
        $user   = (int) $intent->metadata['buyer_id'];
        $result = benecaster_grant_standalone_access( $user, $show, 'sale-' . $intent->metadata['product_id'],
            [ 'source' => 'my-shop', 'external_ref' => $intent->id ] );
        return is_wp_error( $result ) && 'benecaster_purchaser_failed' !== $result->get_error_code() ? $result : null;
    };
    return $handlers;
} );
