<?php
// Give a repeat buyer a WooCommerce coupon

add_action( 'benecaster_episode_sales_purchase_recorded', function ( array $purchase, int $product_id ): void {
    $show_id = (int) ( \BenecasterEpisodeSales\Product\Products::store()->find( $product_id )?->show_id ?? 0 );
    $user    = get_userdata( $purchase['user_id'] );

    if ( 'woocommerce' !== $purchase['source'] || ! $user || ! class_exists( 'WC_Coupon' )
        || 3 !== benecaster_episode_sales_count_purchases( $user->ID, $show_id ) ) {
        return;
    }

    $coupon = new WC_Coupon();
    $coupon->set_code( 'THANKS-' . strtoupper( wp_generate_password( 8, false ) ) );
    $coupon->set_discount_type( 'percent' );
    $coupon->set_amount( 20 );
    $coupon->set_usage_limit( 1 );
    $coupon->set_email_restrictions( [ $user->user_email ] );
    $coupon->save();
}, 10, 2 );
