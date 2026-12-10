<?php
// Create a signed-out buyer's account at the Stripe checkout

// On the server: welcome the new buyer, or add them to a list, before they have paid.
add_action( 'benecaster_episode_sales_buyer_account_created', function ( int $user_id, string $email, int $product_id, int $show_id ): void {
    // The password is never passed. The sale, if they pay, still arrives on
    // benecaster_episode_sales_purchase_recorded (the purchase hooks recipe).
}, 10, 4 );
