<?php
// Read, add and change an episode's Recording View marks and time-zone clocks, and run code when they change

add_action( 'benecaster_podcast_workflow_after_save_recording_marks', function ( int $episode_id, array $marks, int $show_id ): void {
    // Keep an editor's cue sheet in step with the marks.
    my_plugin_write_cue_sheet( $episode_id, array_map(
        fn( array $m ): string => sprintf( '%d:%02d %s', intdiv( $m['at_seconds'], 60 ), $m['at_seconds'] % 60, $m['label'] ),
        $marks
    ) );
}, 10, 3 );
