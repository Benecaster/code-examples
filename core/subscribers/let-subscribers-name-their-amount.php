<?php
// Let subscribers sign up at an amount they name

add_filter( 'benecaster_subscribe_custom_amount', function ( ?array $config, int $show_id, array $tier ): ?array {
    if ( ! benecaster_addon_is_active( 'benecaster-addon-my-addon', $show_id ) || 'pay_what_you_want' !== $tier['tier_slug'] ) {
        return $config;
    }
    return [
        'currency'  => 'USD',
        'intervals' => [ 'month' => [ 'floor' => 300, 'suggested' => [ 300, 500, 1000 ] ] ],
    ];
}, 10, 3 );
