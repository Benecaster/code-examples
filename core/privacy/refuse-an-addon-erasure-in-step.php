<?php
// Refuse your add-on's erasure whenever Benecaster refuses its own

add_filter( 'wp_privacy_personal_data_erasers', function ( array $erasers ): array {
    $erasers['my-addon'] = [
        'eraser_friendly_name' => __( 'My Add-on', 'my-addon' ),
        'callback'             => function ( string $email, int $page = 1 ): array {
            if ( function_exists( 'benecaster_erasure_refusal' ) ) {
                $refusal = benecaster_erasure_refusal( $email );
                if ( null !== $refusal ) {
                    // Already HTML-escaped for WordPress's privacy screen: pass it on as it is.
                    return [ 'items_removed' => false, 'items_retained' => true, 'messages' => [ $refusal ], 'done' => true ];
                }
            }
            $removed = my_addon_erase_person( $email );
            return [ 'items_removed' => $removed > 0, 'items_retained' => false, 'messages' => [], 'done' => true ];
        },
    ];
    return $erasers;
} );
