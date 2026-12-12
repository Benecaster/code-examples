<?php
// Confirm a member's amount change when they make it

add_action( 'benecaster_subscription_named_amount_scheduled', function ( int $user_id, int $show_id, int $old, int $new, string $currency, string $interval, int $effective_at ): void {
    $user = get_userdata( $user_id );
    if ( ! $user ) {
        return;
    }
    benecaster_mail(
        $show_id,
        $user->user_email,
        __( 'Your new amount is set', 'my-addon' ),
        sprintf(
            /* translators: 1: the new amount, 2: the date it starts, 3: the amount paid until then */
            'year' === $interval ? __( 'From %2$s you pay %1$s a year. Until then you keep paying %3$s.', 'my-addon' ) : __( 'From %2$s you pay %1$s a month. Until then you keep paying %3$s.', 'my-addon' ),
            benecaster_format_amount( $new, $currency, $show_id ),
            wp_date( get_option( 'date_format' ), $effective_at ),
            benecaster_format_amount( $old, $currency, $show_id )
        )
    );
}, 10, 7 );
