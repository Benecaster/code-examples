<?php
// Keep a CRM's member since in step when a Joined date is corrected

add_action( 'benecaster_subscriber_joined_date_changed', function ( int $token_id, int $user_id, int $show_id, string $from, string $to, int $actor_id ): void {
    $user = get_userdata( $user_id );
    if ( ! $user ) {
        return;
    }
    // $to is UTC. Send an ISO 8601 instant, never a site-local string.
    $fields = [
        'member_since' => gmdate( 'c', strtotime( $to . ' UTC' ) ),
        'show_id'      => $show_id,
    ];
    // A migration import fires this once per person it backdates, in one
    // request. Queue the CRM call then; make it inline only for one edit.
    if ( function_exists( 'benecaster_is_import' ) && benecaster_is_import() ) {
        wp_schedule_single_event( time(), 'my_crm_update_contact_later', [ $user->user_email, $fields ] );
        return;
    }
    my_crm_update_contact( $user->user_email, $fields );
}, 10, 6 );

add_action( 'my_crm_update_contact_later', 'my_crm_update_contact', 10, 2 );
