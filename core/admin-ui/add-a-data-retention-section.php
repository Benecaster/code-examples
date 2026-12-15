<?php
// Add a data-retention section for your add-on's data

add_action( 'benecaster_boot', function () {
    benecaster_register_addon( 'my-addon', static function (): void {
        // Inside the bootstrap: the section goes away while the add-on is off or lapsed.
        global $wpdb;
        $table = $wpdb->prefix . 'my_addon_episode_notes';

        benecaster_register_retention_section( 'my-addon', [
            'label'       => static fn() => __( 'Episode Notes', 'my-addon' ),
            'description' => static fn() => __( 'Notes kept for each published episode.', 'my-addon' ),
            'tables'      => [ [ 'key' => 'my_addon_episode_notes', 'label' => static fn() => __( 'Notes', 'my-addon' ), 'row_bytes' => 400 ] ],
            'count'       => static fn() => [ 'my_addon_episode_notes' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ) ],
            'preview'     => static fn( $cutoff ) => [
                'my_addon_episode_notes' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table} WHERE episode_id IN ( {$cutoff->episode_subquery()} )" ),
            ],
            'delete'      => static fn( $cutoff, $source ) => [
                'my_addon_episode_notes' => (int) $wpdb->query( "DELETE FROM {$table} WHERE episode_id IN ( {$cutoff->episode_subquery()} )" ),
            ],
        ] );
    } );
} );
