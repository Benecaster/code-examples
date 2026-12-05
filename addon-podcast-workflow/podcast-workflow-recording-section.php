<?php
// Add a section to the Recording View

add_filter( 'benecaster_recording_view_sections', function ( array $sections, int $show_id ): array {
    return $sections + [
        'sponsor-reads' => [
            'label'          => __( 'Sponsor reads', 'my-text-domain' ),
            'default_column' => 'right',
            'priority'       => 40,
            'add_on'         => 'benecaster-addon-sponsor-manager',
        ],
    ];
}, 10, 2 );
