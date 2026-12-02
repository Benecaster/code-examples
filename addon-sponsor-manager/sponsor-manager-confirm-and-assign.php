<?php
// Confirm a sponsor's read on an episode, and open Sponsor Manager's Episode sponsors panel from your own screen, as Podcast Workflow's Sponsor confirmation tile does

// Tick one sponsor's confirmation from your own REST callback.
if ( function_exists( 'benecaster_sponsor_manager_set_sponsor_confirmed' )
    && ! benecaster_sponsor_manager_set_sponsor_confirmed( $episode_id, $sponsor_id, true ) ) {
    return new WP_Error( 'not_on_episode', 'That sponsor is not on this episode.', [ 'status' => 404 ] );
}
