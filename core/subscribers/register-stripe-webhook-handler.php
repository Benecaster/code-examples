<?php
// Register an add-on handler on the shared Stripe webhook endpoint

add_filter( 'benecaster_stripe_webhook_handlers', function ( array $handlers ): array {
    $handlers['customer.subscription.created'] = static function ( \Stripe\Event $event ): ?\WP_Error {
        if ( ! my_addon_record_subscription( $event->data->object ) ) {
            return new \WP_Error( 'my_addon_not_saved', 'Could not save the subscription.' ); // Stripe retries.
        }
        return null;
    };

    // A payment your add-on started with purpose 'episode_sale'.
    $handlers['payment_intent.succeeded:episode_sale'] = static function ( \Stripe\Event $event ): ?\WP_Error {
        $intent = $event->data->object; // your own metadata is on $intent->metadata
        return my_shop_record_sale( $intent ) ? null : new \WP_Error( 'my_shop_not_saved', 'Could not record the sale.' );
    };
    return $handlers;
} );
