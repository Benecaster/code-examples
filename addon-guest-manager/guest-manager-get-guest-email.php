<?php
// Read a guest's email address from another add-on, to let an administrator write to them

// In a manage_options REST route: the episode's guests as recipients for a form.
$recipients = [];
if ( function_exists( 'benecaster_guest_manager_get_guest_email' ) ) {
    foreach ( benecaster_guest_manager_get_episode_guests( $episode_id ) as $guest ) {
        $recipients[] = [
            'guest_id' => $guest['id'],
            'name'     => $guest['name'],
            'email'    => benecaster_guest_manager_get_guest_email( $guest['id'] ), // '' when the guest has none.
        ];
    }
}
