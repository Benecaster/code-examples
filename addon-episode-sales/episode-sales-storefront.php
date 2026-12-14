<?php
// Show products on a page, and restyle or reshape the cards

// Put a "Lifetime access" line under the card of product 7 only.
add_filter( 'benecaster_episode_sales_product_output', function ( string $html, int $product_id, array $atts ): string {
    return 7 === $product_id ? $html . '<p class="my-note">Lifetime access, in your own podcast app.</p>' : $html;
}, 10, 3 );

// A theme that styles the cards itself: keep the add-on's stylesheet off. Read once, on init.
add_filter( 'benecaster_episode_sales_storefront_styles', '__return_false' );
