<?php
// Change or stop the email a person gets when they are assigned calendar work

// Don't email anyone about ideas, only content items. The tags are not passed to the
// send filter, so decide from your own record of the last assignment.
add_action( 'benecaster_content_calendar_after_assign', function ( string $kind ): void {
    $GLOBALS['my_last_assign_kind'] = $kind;
}, 5, 1 );
add_filter( 'benecaster_email_should_send_content_calendar_assigned', function ( bool $send ): bool {
    return $send && 'idea' !== ( $GLOBALS['my_last_assign_kind'] ?? '' );
} );
