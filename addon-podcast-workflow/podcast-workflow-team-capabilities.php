<?php
// Let a team member work on episodes in the Podcast Workflow Workbench, or check what they may do yourself

// Offer your own "Open the run of show" link only to someone who may follow this episode's production.
if ( function_exists( 'benecaster_user_can' ) && benecaster_user_can( 'benecaster_podcast_workflow_view', $show_id ) ) {
    $url = benecaster_get_admin_url( '/episode-workbench/' . $episode_id . '/recording', $show_id );
}
