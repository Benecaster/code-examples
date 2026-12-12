<?php
// React when a member's new amount takes effect

add_action( 'benecaster_subscription_named_amount_changed', function ( int $user_id, int $show_id, int $old, int $new, string $currency, string $interval ): void {
    // Keep your own record of what each member now pays: for a report, a CRM field or a supporter badge.
    update_user_meta( $user_id, "my_addon_named_amount_{$show_id}", [
        'amount'   => $new,
        'currency' => $currency,
        'interval' => $interval,
    ] );
}, 10, 6 );

// Lock amounts once a member has joined: the account page then says so and offers no change.
add_filter( 'benecaster_subscribe_custom_amount', fn( $config ) => is_array( $config ) ? $config + [ 'allow_change' => false ] : $config, 20 );
