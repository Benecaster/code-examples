<?php
// Send to a show's repeat buyers: the `episode-sales:repeat:{N}` broadcast audience

// Who would a "bought 3 or more" broadcast reach on this show?
$user_ids = benecaster_find_audience_user_ids( $show_id, 'episode-sales:repeat:3' );

// Link to the Email Editor's Broadcasts tab with that audience ticked (null without the Email Editor on the show).
$url = function_exists( 'benecaster_email_editor_broadcast_url' )
    ? benecaster_email_editor_broadcast_url( $show_id, 'episode-sales:repeat:3' )
    : null;
