<?php
// Put someone back on the email platform's list when they opt back in

// Someone opted back in to a show's announcements, or all of its email: put them back on the show's email list too.
add_action( 'benecaster_email_resubscribed', function ( $user_id, int $show_id, string $type ): void {
    if ( null === $user_id || ! in_array( $type, [ 'broadcast', 'all' ], true ) ) {
        return; // A link opened while signed out (nothing recorded), or new-episode emails only.
    }
    $user = get_userdata( (int) $user_id );
    if ( $user && function_exists( 'benecaster_email_marketing_resubscribe' ) ) {
        benecaster_email_marketing_resubscribe( $show_id, $user->user_email );
    }
}, 10, 3 );
