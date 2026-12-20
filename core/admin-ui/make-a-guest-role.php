<?php
// Make a Guest role that opens only one add-on screen on one show

benecaster_register_capability( 'benecaster_my_addon_guest_upload', [
    'label'  => static fn() => __( 'Upload guest files', 'my-addon' ),
    'add_on' => 'my-addon',
    // No shipped role holds it by default: only a role an administrator ticks it on.
] );
