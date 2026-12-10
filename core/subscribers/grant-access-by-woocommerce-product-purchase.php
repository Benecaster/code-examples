<?php
// Grant access based on WooCommerce product purchase

/**
 * Open episodes on your website to customers who bought a linked
 * WooCommerce product.
 *
 * Website only: this decides what the episode page, [benecaster_player],
 * [benecaster_episodes] and the other episode shortcodes show. Podcast feeds
 * and audio downloads never read this filter, so a buyer does not get the
 * episode in their podcast app. To sell an episode into a buyer's feed, use
 * the Episode Sales add-on instead, which can also sell through WooCommerce.
 *
 * WooCommerce counts an order as bought once it is Processing or Completed.
 * A fully refunded, canceled or failed order does not count.
 */
add_filter( 'benecaster_episode_is_accessible', function ( bool $access, int $episode_id, int $user_id ): bool {
    // Episode ID => the WooCommerce product IDs that open it. For a variable
    // product, the parent product's ID opens it for any variation.
    $products_by_episode = [
        101 => [ 555 ],
        102 => [ 555, 556 ],
    ];

    // Already open, signed out, or not a linked episode: leave it alone.
    if ( $access || $user_id <= 0 || empty( $products_by_episode[ $episode_id ] ) ) {
        return $access;
    }

    // WooCommerce is not active.
    if ( ! function_exists( 'wc_customer_bought_product' ) ) {
        return $access;
    }

    $user = get_userdata( $user_id );
    if ( ! $user ) {
        return $access;
    }

    foreach ( $products_by_episode[ $episode_id ] as $product_id ) {
        // Matches orders placed while signed in to this account, and guest
        // orders placed with the account's email address.
        if ( wc_customer_bought_product( $user->user_email, $user_id, (int) $product_id ) ) {
            return true;
        }
    }

    return $access;
}, 10, 3 );
