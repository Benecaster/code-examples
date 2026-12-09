<?php
// Read or change a show's sales report

// Add a "per sale" average to each line, per currency.
add_filter( 'benecaster_episode_sales_sales_report', function ( array $report ): array {
    foreach ( $report['products'] as &$line ) {
        $line['average'] = array_map(
            fn ( array $r ): array => [ 'currency' => $r['currency'], 'amount_minor' => $line['sold'] ? intdiv( $r['amount_minor'], $line['sold'] ) : 0 ],
            $line['revenue']
        );
    }
    return $report;
} );
