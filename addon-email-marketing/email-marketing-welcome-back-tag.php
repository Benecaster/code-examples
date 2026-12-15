<?php
// Tag a returning subscriber welcome-back, and one who stayed decided-to-stay

// A real return: tag them "welcome-back".
add_action( 'benecaster_token_reactivated', function ( int $token_id, int $user_id, int $show_id, string $tier_slug = '', string $via = '' ): void {
    if ( 'activation' !== $via || ! function_exists( 'benecaster_email_marketing_tag' ) ) {
        return; // A podcaster's Reset Token, or a core without the fifth argument.
    }
    if ( benecaster_is_member_sync() || ( function_exists( 'benecaster_is_import' ) && benecaster_is_import() ) ) {
        return; // Restoring existing members, not someone coming back. Ask now: both are false later.
    }
    $user = get_userdata( $user_id );
    if ( ! $user ) {
        return;
    }
    if ( ! benecaster_email_marketing_tag( $show_id, $user->user_email, [ 'welcome-back' ] ) ) {
        // Not on the list yet: the add-on is adding them back right now (a show that takes
        // people off the list when they cancel), or never will (Opt-in with no "yes").
        // Try once more after the add-on's sync has had time to run.
        wp_schedule_single_event( time() + 15 * MINUTE_IN_SECONDS, 'my_plugin_welcome_back_retry', [ $show_id, $user->user_email ] );
    }
}, 10, 5 );

add_action( 'my_plugin_welcome_back_retry', function ( int $show_id, string $email ): void {
    if ( function_exists( 'benecaster_email_marketing_tag' ) ) {
        benecaster_email_marketing_tag( $show_id, $email, [ 'welcome-back' ] ); // Still false: they did not join. A tag never adds anyone.
    }
}, 10, 2 );

// Their access ends again: take the tag off, so their next return starts the sequence again.
add_action( 'benecaster_token_revoked', function ( int $token_id, int $user_id, int $show_id ): void {
    $user = get_userdata( $user_id );
    if ( $user && function_exists( 'benecaster_email_marketing_tag' ) ) {
        benecaster_email_marketing_tag( $show_id, $user->user_email, [], [ 'welcome-back' ] );
    }
}, 10, 3 );

// An un-cancel on Benecaster's own memberships: a different message.
add_action( 'benecaster_subscription_resumed', function ( int $user_id, int $show_id ): void {
    $user = get_userdata( $user_id );
    if ( $user && function_exists( 'benecaster_email_marketing_tag' ) ) {
        benecaster_email_marketing_tag( $show_id, $user->user_email, [ 'decided-to-stay' ] );
    }
}, 10, 2 );

// They ask to cancel again: take it off, so a second change of mind is heard too.
add_action( 'benecaster_subscription_cancellation_requested', function ( int $user_id, int $show_id ): void {
    $user = get_userdata( $user_id );
    if ( $user && function_exists( 'benecaster_email_marketing_tag' ) ) {
        benecaster_email_marketing_tag( $show_id, $user->user_email, [], [ 'decided-to-stay' ] );
    }
}, 10, 2 );
