<?php
// React when a migration's grace-period tier lift ends

add_action( 'benecaster_migration_tier_lift_ended', function ( $user_id, $show_id, $context ) {
    // Only the deadline passing is the ordinary end. 'replaced' means a newer lift is
    // running; 'tier_changed' usually means they bought MORE; 'membership_ended' means
    // their token went; 'cleared' is the podcaster's own End lift now.
    if ( 'expired' !== $context['reason'] ) {
        return;
    }

    // ⚠ They have lost nothing they pay for — they are on $context['paid_tier_slug']
    // with the same feed URL. Never word this as access or a feed stopping.
    my_queue_upgrade_offer( $user_id, $show_id, $context['lifted_tier_slug'], $context['paid_tier_slug'] );
}, 10, 3 );
