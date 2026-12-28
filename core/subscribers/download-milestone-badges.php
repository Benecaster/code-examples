<?php
// Award badges for download milestones

// Milestones, highest first: downloads => badge label.
function my_download_milestones(): array {
    return [ 1000 => '1,000 Downloads', 100 => '100 Downloads', 10 => '10 Downloads' ];
}

// 1. Count. One small write per download, nothing more.
add_action( 'benecaster_download_logged', function ( int $episode_id, int $user_id, array $entry ): void {
    if ( $user_id <= 0 ) {
        return; // a public-feed download: nobody to credit
    }
    if ( ! empty( $entry['is_transition'] ) ) {
        return; // a welcome or goodbye sent to them: no download figure counts it
    }
    $range = (string) ( $entry['byte_range'] ?? '' );
    if ( '' !== $range && ! str_starts_with( $range, 'bytes=0-' ) ) {
        return; // a later piece of a download already counted
    }
    $count = (int) get_user_meta( $user_id, 'my_download_count', true );
    update_user_meta( $user_id, 'my_download_count', $count + 1 );
}, 10, 3 );

// 2. Award. Once a day, outside any download. Stored, so it shows in the
//    admin's subscriber panel and on every surface that shows badges.
add_action( 'init', function (): void {
    if ( ! wp_next_scheduled( 'my_award_download_badges' ) ) {
        wp_schedule_event( time(), 'daily', 'my_award_download_badges' );
    }
} );

add_action( 'my_award_download_badges', function (): void {
    $milestones = my_download_milestones();
    $user_ids   = get_users( [
        'fields'       => 'ID',
        'meta_key'     => 'my_download_count',
        'meta_value'   => min( array_keys( $milestones ) ),
        'meta_compare' => '>=',
        'meta_type'    => 'NUMERIC',
    ] );
    foreach ( $user_ids as $user_id ) {
        $user_id = (int) $user_id;
        $count   = (int) get_user_meta( $user_id, 'my_download_count', true );
        $reached = false;
        foreach ( $milestones as $threshold => $label ) {
            if ( ! $reached && $count >= $threshold ) {
                // Writes nothing when the member already holds it.
                benecaster_grant_badge( $user_id, [ 'label' => $label, 'icon_slug' => 'headphones', 'color' => '#0E7490' ] );
                $reached = true; // keep only the highest one reached
            } else {
                // Removes only this job's own grant, never one an admin gave.
                benecaster_remove_badge( $user_id, [ 'label' => $label ] );
            }
        }
    }
} );
