<?php
// Send Contact Form 7 messages to your CRM

add_action( 'wpcf7_mail_sent', function ( $contact_form ) {
    if ( 55 !== (int) $contact_form->id() ) {
        return;
    }
    $data = \WPCF7_Submission::get_instance()?->get_posted_data() ?? [];
    do_action( 'benecaster_crm_push', $data['your-email'] ?? '', 12, [
        'company' => $data['your-company'] ?? '',
    ], [ 'source' => 'contact_form_7' ] );
} );
