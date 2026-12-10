<?php
// Keep receipts in the currency code while the website shows symbols

add_filter( 'benecaster_formatted_amount', function ( string $formatted, int $amount_minor, string $currency, int $show_id, string $style, string $context ): string {
    if ( 'email' !== $context || 'code' === $style ) {
        return $formatted;
    }
    // Same precision as Benecaster, the currency's own: ¥1,500 has none, KWD 5.000 has three.
    $decimals = \Benecaster\Support\Money::decimals_for( $currency );
    return $currency . ' ' . number_format_i18n( \Benecaster\Support\Money::to_major( $amount_minor, $currency ), $decimals );
}, 10, 6 );
