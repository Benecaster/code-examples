<?php
// Send WPForms entries to your CRM

add_action( 'wpforms_process_complete', function ( $fields, $entry, $form_data, $entry_id ) {
    if ( 7 !== (int) $form_data['id'] ) {
        return;
    }
    // Field 1 is the email; field 3 a checkbox list of interests.
    do_action( 'benecaster_crm_push', $fields[1]['value'] ?? '', 12, [
        'interests' => explode( "\n", (string) ( $fields[3]['value'] ?? '' ) ),
    ], [ 'source' => 'wpforms' ] );
}, 10, 4 );
