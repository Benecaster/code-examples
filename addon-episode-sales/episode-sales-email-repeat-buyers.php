<?php
// Send a repeat buyer one email of your own

add_filter( 'benecaster_managed_email_types', function ( array $types ): array {
    $types[] = [
        'type'                  => 'my_repeat_buyer_thanks',
        'label'                 => 'Thanks for your third purchase',
        'description'           => 'Sent once, when a listener buys their third product on a show.',
        'unsubscribable'        => true,
        'default_template_path' => 'repeat-buyer-thanks', // A template NAME, never a path.
        'default_subject'       => 'Thank you, {{display_name}}',
    ];
    return $types;
} );

add_action( 'benecaster_episode_sales_purchase_recorded', function ( array $purchase, int $product_id ): void {
    $show_id = (int) ( \BenecasterEpisodeSales\Product\Products::store()->find( $product_id )?->show_id ?? 0 );

    if ( 'manual' !== $purchase['source'] && $show_id
        && 3 === benecaster_episode_sales_count_purchases( $purchase['user_id'], $show_id ) ) {
        benecaster_send_email( $purchase['user_id'], 'my_repeat_buyer_thanks', '', '', [ 'show_id' => $show_id ] );
    }
}, 10, 2 );
