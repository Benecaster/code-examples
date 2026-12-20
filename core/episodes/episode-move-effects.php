<?php
// Tell the podcaster what your add-on does when an episode moves

add_filter( 'benecaster_episode_move_effects', function ( array $lines, int $episode_id, int $from_show_id, int $to_show_id ): array {
    foreach ( my_addon_sponsors_on( $episode_id ) as $sponsor ) {
        $campaign = my_addon_campaign_for( $sponsor, $to_show_id );
        $lines[]  = $campaign
            ? sprintf(
                /* translators: 1: sponsor name, 2: campaign name, 3: destination show title */
                __( '%1$s moves to its campaign “%2$s” on “%3$s”.', 'my-addon' ),
                $sponsor->name, $campaign->name, get_the_title( $to_show_id )
            )
            : sprintf(
                /* translators: 1: sponsor name, 2: destination show title */
                __( '%1$s is removed: it has no active campaign on “%2$s” covering this episode’s date.', 'my-addon' ),
                $sponsor->name, get_the_title( $to_show_id )
            );
    }
    return $lines;
}, 10, 4 );
