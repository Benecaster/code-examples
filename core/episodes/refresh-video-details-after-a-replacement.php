<?php
// Keep an episode's video size right when your host replaces the file at the same link

// Your host's "video replaced" webhook or background job, after the new file is ready.
function my_plugin_on_video_replaced( int $episode_id, string $direct_link ): void {
    // Sets the URL if it changed, and measures it when it did.
    benecaster_set_episode_video_url( $episode_id, $direct_link );

    // Same link, new file: forget the old numbers and measure again.
    benecaster_refresh_episode_video_details( $episode_id );
}
