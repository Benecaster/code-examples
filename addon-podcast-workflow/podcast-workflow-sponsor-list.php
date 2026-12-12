<?php
// Confirm one sponsor's read on an episode from the Workbench, and read the episode's sponsors there

// Tell the ad desk once every sponsor of an episode has confirmed its read.
add_action( 'benecaster_sponsor_manager_after_confirm_sponsor', function ( int $episode_id, int $sponsor_id, bool $confirmed, int $show_id ): void {
    $sponsors = benecaster_sponsor_manager_get_episode_sponsors( $episode_id );
    if ( $confirmed && $sponsors && ! in_array( false, array_column( $sponsors, 'confirmed' ), true ) ) {
        my_plugin_notify_ad_desk( $episode_id );
    }
}, 10, 4 );
