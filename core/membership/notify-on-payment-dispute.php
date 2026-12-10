<?php
// Tell your team when a subscriber disputes a payment

add_action( 'benecaster_subscription_payment_disputed', function ( int $user_id, int $show_id, string $dispute_id, array $details ): void {
    $user   = $user_id > 0 ? get_userdata( $user_id ) : false;
    $who    = $user ? $user->user_email : 'a former subscriber';
    $amount = benecaster_format_amount( (int) $details['amount'], strtoupper( (string) $details['currency'] ), $show_id );
    $ended  = 'failed' === $details['cancel'] ? ' Stripe refused to stop the renewals: cancel it in Stripe.' : '';

    wp_remote_post( MY_SLACK_WEBHOOK_URL, [
        'headers' => [ 'Content-Type' => 'application/json' ],
        'body'    => wp_json_encode( [
            'text' => sprintf( '%s disputed a %s payment for %s (%s).%s', $who, $amount, get_the_title( $show_id ), $details['reason'], $ended ),
        ] ),
    ] );
}, 10, 4 );
