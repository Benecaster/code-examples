<?php
// Read or change a show's Recording View layout, and run code when a show saves it

add_action( 'benecaster_podcast_workflow_after_save_recording_layout', function ( int $show_id, array $sections ): void {
    foreach ( $sections as $section ) {
        if ( 'script' === $section['id'] && ! $section['on'] ) {
            my_plugin_note_script_hidden( $show_id );
        }
    }
}, 10, 2 );
