<?php
// Check what a team member may do on a show's Content Calendar

// Show your own "Plan a post" button only to people who can plan content on this show.
if ( function_exists( 'benecaster_user_can' ) && benecaster_user_can( 'benecaster_calendar_edit', $show_id ) ) {
    my_addon_render_plan_button( $show_id );
}
