<?php
// Mirror built-in tier CRUD into an external CRM, billing dashboard, or reporting pipeline

add_action( 'benecaster_membership_tier_created', function ( int $tier_id, array $tier ): void {
    my_crm_upsert_plan( [
        'external_id' => 'benecaster:' . $tier['show_id'] . ':' . $tier['tier_slug'],
        'name'        => $tier['tier_name'],
        'monthly'     => $tier['monthly_price'],
        'annual'      => $tier['annual_price'],
        'active'      => $tier['is_active'],
    ] );
}, 10, 2 );

add_action( 'benecaster_membership_tier_deleted', function ( int $tier_id, int $show_id, string $tier_slug ): void {
    my_crm_deactivate_plan( 'benecaster:' . $show_id . ':' . $tier_slug );
}, 10, 3 );

// A reorder on Memberships → Tiers fires this once for the show, NOT
// benecaster_membership_tier_updated per tier. Rank = position (0 = lowest).
add_action( 'benecaster_membership_tiers_reordered', function ( int $show_id, array $tier_ids ): void {
    foreach ( $tier_ids as $rank => $tier_id ) {
        my_crm_set_plan_rank( $show_id, $tier_id, $rank );
    }
}, 10, 2 );

// On a show that uses a membership plugin, tiers are reordered on the Tier
// Mapping board instead, and the hook carries tier SLUGS, not ids.
// Same rule: rank = position, 0 = lowest.
add_action( 'benecaster_tier_map_reordered', function ( int $show_id, array $tier_slugs ): void {
    foreach ( $tier_slugs as $rank => $slug ) {
        my_crm_set_plan_rank( $show_id, $slug, $rank );
    }
}, 10, 2 );
