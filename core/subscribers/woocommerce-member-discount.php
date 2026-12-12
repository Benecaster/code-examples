<?php
// An automatic member discount in a WooCommerce store

/**
 * Give members of your show an automatic discount in your WooCommerce store.
 *
 * A signed-in customer with an active membership on the show gets a
 * percentage off the products you list, as a "Member discount" line in the
 * cart and at checkout. There is no coupon to share, and it follows people as
 * they join and cancel.
 *
 * - Any active membership counts, free plans included. To leave free-plan
 *   members out, set $default_rate to 0 and list your paid tiers in
 *   $rates_by_tier.
 * - A guest checkout gets no discount: nobody is signed in to check.
 * - A member who is signed out gets no discount until they sign in. Signing
 *   in on the checkout page brings it in straight away.
 * - When the show's membership system cannot answer (none is set up, or its
 *   plugin is deactivated), nobody gets the discount.
 * - It is worked out on the listed products' prices before coupons, so a
 *   coupon and the member discount both apply.
 */
add_action( 'woocommerce_cart_calculate_fees', function ( $cart ) {
    $show_id      = 123;          // Your show's ID.
    $product_ids  = [ 555, 556 ]; // Discounted products. A variable product's ID covers all its variations.
    $default_rate = 10;           // Percent off for any member.
    $rates_by_tier = [            // Optional: a different percentage per tier, by tier slug.
        'gold' => 20,
    ];

    $user_id = get_current_user_id();
    if ( $user_id <= 0 ) {
        return;
    }

    // True: a member. False: not. Null: the show cannot tell, so no discount.
    if ( true !== benecaster_user_has_active_membership( $show_id, $user_id ) ) {
        return;
    }

    $tier = benecaster_get_user_tier_for_show( $show_id, $user_id );
    $rate = $rates_by_tier[ $tier ] ?? $default_rate;
    if ( $rate <= 0 ) {
        return;
    }

    $eligible = 0.0;
    foreach ( $cart->get_cart() as $item ) {
        if ( in_array( (int) $item['product_id'], $product_ids, true ) ) {
            $eligible += (float) $item['line_subtotal'];
        }
    }
    if ( $eligible <= 0 ) {
        return;
    }

    $discount = round( $eligible * $rate / 100, wc_get_price_decimals() );

    // A negative fee. Taxable, so tax is worked out on the discounted price.
    $cart->add_fee( 'Member discount', -$discount, true );
} );
