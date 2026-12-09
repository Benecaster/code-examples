<?php
// Sell one-off access and email the buyer their feed

// When a product is saved: the slug names the product, never the buyer.
benecaster_set_grant_episodes( $show_id, 'sale-season-one', $product_episode_ids );

// When an order is paid.
$granted = benecaster_grant_standalone_access( $user_id, $show_id, 'sale-season-one', [
    'source'       => 'my-shop',
    'external_ref' => (string) $order_id,
] );
if ( is_wp_error( $granted ) ) {
    // e.g. benecaster_grant_slug_tier: the slug is already one of the show's tiers. Pick another.
    error_log( 'Grant refused: ' . $granted->get_error_code() );
}

// A buyer who had no working feed: Benecaster made one. Send the access email.
add_action( 'benecaster_purchaser_created', function ( int $token_id, int $user_id, int $show_id, ?string $feed_url ): void {
    my_shop_send_access_email( $user_id, $show_id, $feed_url ); // $feed_url null: point them at their account page.
}, 10, 4 );

// A buyer who already listens (a subscriber or follower) gets no action. Email them yourself, with:
$url = benecaster_get_listener_feed_url( $user_id, $show_id ); // null when it cannot be recovered

// On a full refund.
benecaster_revoke_standalone_access( $user_id, $show_id, 'sale-season-one' );
