<?php
// Chart revenue from Patreon and other platforms beside Benecaster's

/**
 * Revenue from outside Benecaster, read from a CSV you keep.
 * Columns, with a header row: month (YYYY-MM), source, currency (ISO code), amount.
 *
 * @return array [ source => [ currency => [ 'YYYY-MM' => minor units ] ] ]
 */
function my_outside_revenue( string $csv_path ): array {
    $handle = is_readable( $csv_path ) ? fopen( $csv_path, 'r' ) : false;
    if ( false === $handle ) {
        return [];
    }

    $by_source = [];
    fgetcsv( $handle, null, ',', '"', '' ); // the header row
    while ( false !== ( $row = fgetcsv( $handle, null, ',', '"', '' ) ) ) {
        if ( count( $row ) < 4 ) {
            continue;
        }
        [ $month, $source, $currency, $amount ] = array_map( 'trim', $row );
        $currency = strtoupper( $currency );
        if ( ! preg_match( '/^\d{4}-\d{2}$/', $month ) || '' === $source
            || ! preg_match( '/^[A-Z]{3}$/', $currency ) || ! is_numeric( $amount ) ) {
            continue; // a row we can't read is skipped, never guessed at
        }
        $minor = (int) round( (float) $amount * 10 ** my_currency_decimals( $currency ) );
        $by_source[ $source ][ $currency ][ $month ] =
            ( $by_source[ $source ][ $currency ][ $month ] ?? 0 ) + $minor; // never across currencies
    }
    fclose( $handle );

    return $by_source;
}

/** Decimal places in a currency's minor unit, the way Benecaster counts them. */
function my_currency_decimals( string $currency ): int {
    if ( in_array( $currency, [ 'BHD', 'JOD', 'KWD', 'OMR', 'TND' ], true ) ) {
        return 3;
    }
    $zero_decimal = [ 'BIF', 'CLP', 'DJF', 'GNF', 'JPY', 'KMF', 'KRW', 'MGA', 'PYG',
        'RWF', 'VND', 'VUV', 'XAF', 'XOF', 'XPF' ];
    return in_array( $currency, $zero_decimal, true ) ? 0 : 2; // ISK and UGX count in hundredths: 2
}

// One series per source, Benecaster's own beside them:
// $series = [ 'Benecaster' => my_monthly_membership_revenue( $show_id )['by_currency'] ]
//     + my_outside_revenue( '/home/example/private/outside-revenue.csv' );
