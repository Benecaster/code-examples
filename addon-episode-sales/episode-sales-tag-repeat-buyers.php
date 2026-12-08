<?php
// Tag a repeat buyer in the podcaster's email tool

add_action( 'benecaster_episode_sales_purchase_recorded', function ( array $purchase, int $product_id ): void {
    if ( 'manual' === $purchase['source'] || ! function_exists( 'benecaster_email_marketing_tag' ) ) {
        return; // A gift is not a purchase.
    }

    $show_id = (int) ( \BenecasterEpisodeSales\Product\Products::store()->find( $product_id )?->show_id ?? 0 );
    $user    = get_userdata( $purchase['user_id'] );

    if ( $show_id && $user && benecaster_episode_sales_count_purchases( $user->ID, $show_id ) >= 3 ) {
        benecaster_email_marketing_tag( $show_id, $user->user_email, [ 'repeat-buyer' ] );
    }
}, 10, 2 );
