<?php
// Turn sponsor pages on, decide which sponsor has one, and choose its address

// Only sponsors in the "local" category get a public page.
add_filter( 'benecaster_sponsor_manager_has_sponsor_page', function ( bool $has_page, int $sponsor_id ): bool {
    return $has_page && has_term( 'local', 'benecaster_sponsor_category', $sponsor_id );
}, 10, 2 );

// Prefix every new sponsor address with "partner-".
add_filter( 'benecaster_sponsor_manager_sponsor_page_slug', function ( string $slug ): string {
    return 'partner-' . $slug;
} );
