<?php
// Give name-your-price members who pay at least a set amount a bonus tier, in their podcast feed and on your site

/**
 * Name-your-price members who pay at least a level's amount hear that level's
 * bonus tier in their podcast feed and on your site, for as long as they keep
 * paying it. Through core's tier lift: their own tier,
 * their feed URL, their billing and the paying count do not change.
 *
 * Needs Benecaster with tier lifts and NYOP Subscriptions. Change the three
 * constants, nothing else.
 */

/**
 * Your levels, per show: the currency the amounts are written in, and each
 * level's monthly amount in minor units (cents for USD) => the bonus tier it
 * lifts to. A member is lifted to the highest level their amount reaches; an
 * annual amount counts as a twelfth of itself a month. As many levels as you
 * like; each bonus tier must rank above the name-your-price tier.
 */
const MY_NYOP_BONUS_LEVELS = [
    123 => [ // The show's post ID.
        'currency' => 'USD',
        'levels'   => [
            500  => 'supporter-plus', // $5.00 a month ($60.00 a year) or more.
            2000 => 'patron',         // $20.00 a month ($240.00 a year) or more.
        ],
    ],
];

/** Names these lifts. You see it on the subscriber panel as "Lifted by nyop-bonus". */
const MY_NYOP_BONUS_SOURCE = 'nyop-bonus';

/** Days past the paid period a lift lasts, so a renewal that arrives late does not drop the extras. */
const MY_NYOP_BONUS_MARGIN_DAYS = 3;

/**
 * The bonus tier a member's amount reaches on a show, with their period, or
 * null: not a name-your-price member there, the add-on is off for the show,
 * another currency, or under every level.
 *
 * @return array{tier: string, interval: string}|null
 */
function my_nyop_bonus_tier( int $user_id, int $show_id ): ?array {
    $config = MY_NYOP_BONUS_LEVELS[ $show_id ] ?? null;
    $paid   = null === $config ? null : benecaster_nyop_subscriptions_get_subscriber_amount( $user_id, $show_id );
    if ( null === $paid || $config['currency'] !== $paid['currency'] ) {
        return null;
    }

    $monthly = 'year' === $paid['interval'] ? intdiv( $paid['amount'], 12 ) : $paid['amount']; // Minor units.
    $levels  = $config['levels'];
    ksort( $levels );

    $tier = null;
    foreach ( $levels as $amount => $slug ) {
        if ( $monthly >= $amount ) {
            $tier = $slug;
        }
    }

    return null === $tier ? null : [ 'tier' => $tier, 'interval' => $paid['interval'] ];
}

/** Lift, move or end a member's bonus to match what they pay now. */
function my_nyop_bonus_apply( int $user_id, int $show_id ): void {
    if ( ! isset( MY_NYOP_BONUS_LEVELS[ $show_id ] )
        || ! function_exists( 'benecaster_lift_tier' )
        || ! function_exists( 'benecaster_nyop_subscriptions_get_subscriber_amount' ) ) {
        return;
    }

    // One lift at a time, and a new one replaces a running one. Never overwrite
    // someone else's, such as a migrating patron's grace window: wait for it to
    // end (the benecaster_tier_lift_ended listener below picks it up then).
    $running = benecaster_get_tier_lift( $user_id, $show_id );
    if ( null !== $running && MY_NYOP_BONUS_SOURCE !== $running['source'] ) {
        return;
    }

    $bonus = my_nyop_bonus_tier( $user_id, $show_id );
    if ( null === $bonus ) {
        if ( null !== $running ) {
            benecaster_end_tier_lift( $user_id, $show_id );
        }
        return;
    }

    // To the end of the period just paid for, plus the margin. Each renewal
    // replaces the lift with one ending a period later.
    $ends_at = strtotime( 'year' === $bonus['interval'] ? '+1 year' : '+1 month' ) + MY_NYOP_BONUS_MARGIN_DAYS * 86400;
    $result  = benecaster_lift_tier( $user_id, $show_id, $bonus['tier'], $ends_at, MY_NYOP_BONUS_SOURCE );
    if ( is_wp_error( $result ) ) {
        // benecaster_tier_lift_not_higher: the bonus tier does not rank above their tier.
        error_log( sprintf( 'NYOP bonus tier for user %d on show %d: %s', $user_id, $show_id, $result->get_error_code() ) );
    }
}

// Joined, renewed (or switched monthly <-> annual), and an amount change landed
// at the renewal. Never when a change is only scheduled: they still pay the old
// amount until it lands.
add_action( 'benecaster_subscription_activated', fn( $user_id, $show_id ) => my_nyop_bonus_apply( (int) $user_id, (int) $show_id ), 20, 2 );
add_action( 'benecaster_subscription_renewed', fn( $user_id, $show_id ) => my_nyop_bonus_apply( (int) $user_id, (int) $show_id ), 20, 2 );
add_action( 'benecaster_subscription_named_amount_changed', fn( $user_id, $show_id ) => my_nyop_bonus_apply( (int) $user_id, (int) $show_id ), 20, 2 );

// Someone else's lift ran out, or you ended it from the subscriber panel: the
// bonus can start now rather than at the next renewal. Your own lift ending is
// left alone: "cleared" is you pressing End lift now, and the next renewal
// brings it back.
add_action( 'benecaster_tier_lift_ended', function ( $user_id, $show_id, $lifted, $paid, $reason, $source ): void {
    if ( MY_NYOP_BONUS_SOURCE !== $source && in_array( $reason, [ 'expired', 'cleared' ], true ) ) {
        my_nyop_bonus_apply( (int) $user_id, (int) $show_id );
    }
}, 20, 6 );

// The account page does not mention a lift, so tell the member there.
add_action( 'benecaster_after_account_subscription', function ( $show_id, $user_id ): void {
    $lift = function_exists( 'benecaster_get_tier_lift' ) ? benecaster_get_tier_lift( (int) $user_id, (int) $show_id ) : null;
    if ( null === $lift || MY_NYOP_BONUS_SOURCE !== $lift['source'] ) {
        return;
    }

    $name = $lift['tier_slug'];
    foreach ( benecaster_get_show_tiers( (int) $show_id ) as $tier ) {
        if ( $tier['slug'] === $lift['tier_slug'] ) {
            $name = $tier['name'];
        }
    }

    printf(
        '<p>%s</p>',
        /* translators: %s: the bonus tier's name, e.g. "Supporter Plus" */
        esc_html( sprintf( __( 'Thank you for paying more: your podcast feed includes %s.', 'my-plugin' ), $name ) )
    );
}, 10, 2 );
