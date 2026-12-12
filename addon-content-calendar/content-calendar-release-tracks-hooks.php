<?php
// Run your own code when a show's Content Calendar release tracks are saved

add_action( 'benecaster_content_calendar_after_save_release_tracks', function ( array $tracks, int $show_id ): void {
    update_post_meta( $show_id, '_my_addon_release_track_count', count( $tracks ) );
}, 10, 2 );
