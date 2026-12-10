<?php
// Offer your add-on's audience on the Email Editor's Broadcasts tab, and link to the tab with it ticked

// 1. Who is in it: Benecaster asks this when it counts the reach and when it sends.
add_filter( 'benecaster_broadcast_audience_user_ids', function ( array $user_ids, string $audience, int $show_id ): array {
    return 'my-addon:vip' === $audience ? my_addon_vip_user_ids( $show_id ) : $user_ids;
}, 10, 3 );

// 2. Offer it on the tab, only where your add-on is on.
add_filter( 'benecaster_email_editor_broadcast_audiences', function ( array $choices, int $show_id ): array {
    if ( benecaster_addon_is_active( 'benecaster-addon-my-addon', $show_id ) ) {
        $choices[] = [
            'slug'        => 'my-addon:vip',
            'label'       => __( 'VIP listeners', 'my-addon' ),
            'description' => __( 'Everyone you marked as a VIP.', 'my-addon' ),
        ];
    }
    return $choices;
}, 10, 2 );

// 3. A button that opens the tab with it ticked (null when Email Editor is off for the show).
$url = function_exists( 'benecaster_email_editor_broadcast_url' )
    ? benecaster_email_editor_broadcast_url( $show_id, 'my-addon:vip' )
    : null;
