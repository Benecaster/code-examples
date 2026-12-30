<?php
// Register an add-on CPT with the custom field system

// PHP — register the CPT from the gated boot, on init
add_action( 'benecaster_boot', function ( \Benecaster\Container $container ) {
    benecaster_register_addon(
        'benecaster-addon-guest-manager',
        static function ( \Benecaster\Container $container ): void {
            // Runs only while the add-on is switched on for at least one show.
            add_action( 'init', static function (): void {
                benecaster_register_field_cpt( 'benecaster_guest', __( 'Guest', 'benecaster-guest-manager' ) );
            } );
        }
    );
} );

// PHP — the same registration, letting team members read and save the values. Use this call
// in place of the one above.
benecaster_register_field_cpt(
    'benecaster_guest',
    __( 'Guest', 'benecaster-guest-manager' ),
    static function ( int $object_id, string $action ): bool {
        // $object_id is 0 for a record not saved yet; $action is 'read' or 'write'.
        foreach ( benecaster_get_team_show_ids() as $show_id ) {
            if ( benecaster_addon_is_active( 'benecaster-addon-guest-manager', $show_id )
                && current_user_can( 'my_addon_manage_guests', $show_id ) ) {
                return true;
            }
        }
        return false;
    }
);

// React — fetch and save field values in your own editor: see the TSX example above, which
// uses window.BenecasterExtensions.useFieldValues and useSaveFieldValues inside a fill.
