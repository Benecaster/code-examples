<?php
// Copy your own per-episode data when an episode is duplicated

add_action( 'benecaster_episode_duplicated', function ( int $copy_id, int $source_id, int $show_id ): void {
    // Custom field values: read the original's, write them to the copy through the public setter.
    foreach ( my_plugin_field_ids_for_show( $show_id ) as $field_id ) {
        $value = benecaster_get_field( $field_id, $source_id );
        if ( null !== $value ) {
            benecaster_update_field( $field_id, $copy_id, $value );
        }
    }

    // Your own table: a fresh row for the copy, never the original's IDs.
    my_addon_copy_episode_settings( $source_id, $copy_id );
}, 10, 3 );
