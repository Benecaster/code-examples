<?php
// Remove listeners from your CRM when the retention sweep removes them

add_action( 'benecaster_after_gdpr_purge', function ( string $source, array $result ): void {
    if ( 'cron' !== $source ) {
        return; // Erasure requests already clear the CRM themselves.
    }

    // 'benecaster' clears only what Benecaster wrote (its fields and notes).
    // 'whole' deletes the contact record itself, YOUR OWN notes and fields on it included.
    $outcome = benecaster_crm_erase_person( (int) $result['user_id'], 'benecaster' );

    if ( is_wp_error( $outcome ) && 'benecaster_crm_erase_nothing_sent' !== $outcome->get_error_code() ) {
        error_log( 'CRM cleanup skipped: ' . $outcome->get_error_message() );
    }
}, 10, 2 );
