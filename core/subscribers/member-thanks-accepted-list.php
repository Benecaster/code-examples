<?php
// Show the names you accepted for an episode in its show notes

add_filter( 'benecaster_member_thanks_episode_list', function ( ?array $rows, int $episode_id, int $show_id ): ?array {
    $accepted = my_plugin_accepted_user_ids( $episode_id ); // [] = accepted nobody; null = not decided yet
    if ( null === $accepted ) {
        return $rows; // let the live query run
    }
    return array_map( static function ( int $user_id ) use ( $show_id ): array {
        $user = get_userdata( $user_id );
        return [
            'user_id'      => $user_id,
            'display_name' => $user ? $user->display_name : '',
            'tier_slug'    => benecaster_get_user_tier_for_show( $show_id, $user_id ),
            'joined_at'    => '',
        ];
    }, $accepted );
}, 10, 3 );
