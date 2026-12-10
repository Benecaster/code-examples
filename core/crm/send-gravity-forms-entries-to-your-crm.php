<?php
// Send Gravity Forms entries to your CRM

add_action( 'gform_after_submission_3', function ( $entry, $form ) {
    do_action( 'benecaster_crm_push', rgar( $entry, '2' ), 12, [
        'company'  => rgar( $entry, '4' ),
        'jobtitle' => rgar( $entry, '5' ),
    ], [ 'source' => 'gravity_forms' ] );
}, 10, 2 );
