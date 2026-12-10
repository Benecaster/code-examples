<?php
// Send Ninja Forms submissions to your CRM

add_action( 'ninja_forms_after_submission', function ( $form_data ) {
    if ( 4 !== (int) $form_data['form_id'] ) {
        return;
    }
    $values = [];
    foreach ( $form_data['fields'] as $field ) {
        $values[ $field['key'] ] = $field['value'];
    }
    do_action( 'benecaster_crm_push', $values['email'] ?? '', 12, [
        'company'       => $values['company'] ?? '',
        'podcast_topic' => $values['podcast_topic'] ?? '',
    ], [ 'source' => 'ninja_forms' ] );
} );
