<?php
// Let a team member choose episode guests or work on the guest roster, or check *View guests* and *Manage guests* yourself

// Your own episode panel: show the guests to whoever may see them, and a button to whoever may change them.
$manage = benecaster_user_can( 'benecaster_guest_manager_manage_guests', $show_id );
$view   = $manage || benecaster_user_can( 'benecaster_guest_manager_view_guests', $show_id );

if ( $view ) {
    foreach ( benecaster_guest_manager_get_episode_guests( $episode_id ) as $guest ) {
        echo '<li>' . esc_html( $guest['name'] ) . '</li>';
    }
}
if ( $manage ) {
    echo '<button type="button">' . esc_html__( 'Change Guests', 'my-addon' ) . '</button>';
}
