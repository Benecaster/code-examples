<?php
// Move your own dates when an episode is rescheduled

add_action( 'benecaster_episode_rescheduled', function ( int $episode_id, int $show_id, string $old_local, string $new_local ): void {
    $tz    = wp_timezone();
    $shift = ( new DateTimeImmutable( $new_local, $tz ) )->getTimestamp()
           - ( new DateTimeImmutable( $old_local, $tz ) )->getTimestamp();
    foreach ( my_plugin_due_dates( $episode_id ) as $task_id => $due_utc ) {
        my_plugin_set_due_date( $task_id, gmdate( 'Y-m-d H:i:s', strtotime( $due_utc . ' UTC' ) + $shift ) );
    }
}, 10, 4 );
