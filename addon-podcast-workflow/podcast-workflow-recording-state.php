<?php
// Read what an episode's hosts share in the Recording View, change it, and run code when it changes

add_action( 'benecaster_podcast_workflow_after_save_recording_state', function ( int $episode_id, array $state, int $show_id ): void {
    // Light the studio's "on air" sign while the shared timer runs.
    my_plugin_on_air_light( null !== ( $state['timer']['running_since'] ?? null ) );
}, 10, 3 );
