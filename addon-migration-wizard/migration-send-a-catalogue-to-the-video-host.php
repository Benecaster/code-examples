<?php
// Send a migrated catalogue's videos to the podcaster's own video host, and read what each episode answered

add_action( 'benecaster_migration_video_bulk_complete', function ( array $summary, int $show_id ): void {
    // Queued, not arrived: the host is asked afterwards, a few episodes at a time.
    foreach ( $summary['outcomes'] as $outcome ) {
        if ( ! $outcome['ordinary'] ) {
            error_log( sprintf( 'Episode %d: %s', $outcome['episodeId'], $outcome['reason'] ) );
        }
    }
}, 10, 2 );
