<?php
// Tag listeners on the anniversary of joining

// Walk the site's users once an hour, 200 at a time.
add_action( 'init', function (): void {
    if ( ! wp_next_scheduled( 'my_plugin_listener_milestones' ) ) {
        wp_schedule_event( time() + HOUR_IN_SECONDS, 'hourly', 'my_plugin_listener_milestones' );
    }
} );

add_action( 'my_plugin_listener_milestones', function (): void {
    if ( ! function_exists( 'benecaster_email_marketing_tag' ) || ! function_exists( 'benecaster_addon_active_show_ids' ) ) {
        return;
    }
    $shows = benecaster_addon_active_show_ids( 'benecaster-addon-email-marketing' );
    if ( [] === $shows ) {
        return;
    }

    $page  = max( 1, (int) get_option( 'my_plugin_milestones_page', 1 ) );
    $users = get_users( [ 'fields' => [ 'ID', 'user_email' ], 'number' => 200, 'paged' => $page, 'orderby' => 'ID', 'order' => 'ASC' ] );
    update_option( 'my_plugin_milestones_page', [] === $users ? 1 : $page + 1, false ); // Past the last user: start again.

    $now = new DateTimeImmutable( 'now', new DateTimeZone( 'UTC' ) );
    foreach ( $users as $user ) {
        foreach ( $shows as $show_id ) {
            my_plugin_tag_listener_milestone( (int) $user->ID, (string) $user->user_email, (int) $show_id, $now );
        }
    }
} );

function my_plugin_tag_listener_milestone( int $user_id, string $email, int $show_id, DateTimeImmutable $now ): void {
    $data = benecaster_get_subscriber_data( $email, $show_id );
    if ( ! $data || 'active' !== $data['token_status'] || null === $data['subscribed_at'] || ! empty( $data['subscribed_at_is_sync_date'] ) ) {
        return; // Not a current listener, or the date is only the day Sync Existing Members ran: no real join date.
    }

    $joined  = new DateTimeImmutable( $data['subscribed_at'] );
    $years   = $joined->diff( $now )->y;
    $reached = 0;
    foreach ( [ 1, 5, 10 ] as $milestone ) {
        if ( $years >= $milestone ) {
            $reached = $milestone;
        }
    }

    $key = 'my_plugin_listener_milestone_' . $show_id;
    if ( $reached <= (int) get_user_meta( $user_id, $key, true ) ) {
        return; // None reached, or already tagged.
    }

    if ( $joined->modify( "+{$reached} years +30 days" ) < $now ) {
        update_user_meta( $user_id, $key, $reached ); // Passed before this ran: remember it, send nothing.
        return;
    }

    $tag = 1 === $reached ? 'listener-1-year' : "listener-{$reached}-years";
    if ( benecaster_email_marketing_tag( $show_id, $email, [ $tag ] ) ) {
        update_user_meta( $user_id, $key, $reached );
    }
}
