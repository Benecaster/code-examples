<?php
// Read the Sponsors panel's figures from code, or change them

// Leave a house sponsor out of the Sponsors panel.
add_filter( 'benecaster_sponsor_manager_analytics_panel', function ( array $panel ): array {
    $panel['sponsors'] = array_values( array_filter( $panel['sponsors'], static fn( array $s ): bool => 'Our Own Show' !== $s['company'] ) );
    return $panel;
} );
