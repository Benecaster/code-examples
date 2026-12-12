<?php
// Send a listener's changed Listener-field answer to your own list

add_action( 'benecaster_field_value_saved', function ( int $field_id, int $object_id, string $cpt_slug, mixed $value ): void {
    if ( 'benecaster_listener' !== $cpt_slug ) {
        return;
    }
    $owner = benecaster_get_token_owner( $object_id );
    if ( null === $owner ) {
        return;
    }
    $keys = array_column( benecaster_get_show_listener_fields( $owner['show_id'] ), 'key', 'id' );
    $map  = [ 'city' => 'CITY', 'spanish_level' => 'LEVEL' ]; // Your field key => your list's field.
    $key  = $keys[ $field_id ] ?? null;
    $user = get_userdata( $owner['user_id'] );
    if ( null !== $key && isset( $map[ $key ] ) && $user ) {
        my_list_update_contact( $user->user_email, [ $map[ $key ] => $value ] );
    }
}, 10, 4 );
