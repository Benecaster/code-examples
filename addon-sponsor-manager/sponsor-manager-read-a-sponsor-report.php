<?php
// Read a sponsor's report from code, or add to it, as the Sponsors screen's Report tab does

// Add each campaign's total cost to the report a sponsor is sent.
add_filter( 'benecaster_sponsor_manager_report', function ( array $report ): array {
    foreach ( $report['shows'] as $s => $show ) {
        foreach ( $show['campaigns'] as $c => $campaign ) {
            $cost = 'flat' === $campaign['rate_type'] ? $campaign['rate_minor'] : array_sum( array_column( $campaign['episodes'], 'rate_minor' ) );
            $report['shows'][ $s ]['campaigns'][ $c ]['my_total_cost_minor'] = $cost;
        }
    }
    return $report;
} );
