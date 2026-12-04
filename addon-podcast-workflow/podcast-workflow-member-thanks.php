<?php
// Act when a podcaster accepts an episode's Member Thanks list, and draw, accept or reset it yourself

// Send each thanked member a personal note from your own CRM.
add_action( 'benecaster_member_thanks_accepted', function ( int $episode_id, array $accepted_user_ids, int $show_id ): void {
    foreach ( $accepted_user_ids as $user_id ) {
        my_crm_log_thanks( $user_id, get_the_title( $episode_id ) );
    }
}, 10, 3 );
