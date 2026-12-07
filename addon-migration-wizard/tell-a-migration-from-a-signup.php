<?php
// Tell a Migration Wizard import from a live signup in your own listener

add_action( 'benecaster_token_generated', function ( int $token_id, int $user_id, int $show_id ): void {
    // Ask HERE, while the action runs. A queued job always hears false.
    if ( function_exists( 'benecaster_is_import' ) && benecaster_is_import() ) {
        return; // A migrated listener: they were already this podcaster's audience.
    }

    my_welcome_a_new_signup( $user_id, $show_id );
}, 10, 3 );
