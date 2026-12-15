<?php
// Read a guest's pronunciation and time zone from another add-on, for the hosts

// In a manage_options REST route: a clock for each of the episode's guests who has a time zone.
$clocks = [];
if ( function_exists( 'benecaster_guest_manager_get_guest_timezone' ) ) {
    foreach ( benecaster_guest_manager_get_episode_guests( $episode_id ) as $guest ) {
        $tz = benecaster_guest_manager_get_guest_timezone( $guest['id'] );
        if ( '' !== $tz ) {
            $clocks[] = [ 'label' => $guest['name'], 'timezone' => $tz ];
        }
    }
}
