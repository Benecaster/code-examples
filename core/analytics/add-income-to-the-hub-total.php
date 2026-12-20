<?php
// Add your add-on's income to The Hub's total income

add_filter( 'benecaster_total_income', static function ( array $by_currency, int $show_id, string $date_from, string $date_to ): array {
    if ( ! benecaster_addon_is_active( 'benecaster-addon-acme-sponsors', $show_id ) ) {
        return $by_currency;
    }
    // Your own table: minor units per currency, UTC bounds inclusive.
    foreach ( acme_sponsor_income( $show_id, $date_from, $date_to ) as $currency => $minor ) {
        $by_currency[ $currency ] = ( $by_currency[ $currency ] ?? 0 ) + (int) $minor;
    }
    return $by_currency;
}, 10, 4 );
