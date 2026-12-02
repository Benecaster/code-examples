<?php
// Read and save a reference's bibliography type and affiliate switch, and know when its typed data changes

// Log every reference newly marked as an affiliate link, for the show's compliance review.
add_action( 'benecaster_show_notes_bibliography_after_reference_save', function ( int $reference_id, int $show_id, array $new, array $old ): void {
    if ( $new['is_affiliate'] && ! $old['is_affiliate'] ) {
        error_log( sprintf( 'Show %d: reference %d is now marked as an affiliate link.', $show_id, $reference_id ) );
    }
}, 10, 4 );
