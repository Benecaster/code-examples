<?php
// Draw your content inside the Recording View's script

// Outside your gated boot, so a show with your add-on off still shows the note.
add_action( 'benecaster_boot', function () {
    add_filter( 'benecaster_recording_view_placeholders', function ( array $placeholders, int $show_id ): array {
        return $placeholders + [
            'my_cue' => [
                'label'  => __( 'Production cue', 'my-text-domain' ),
                'add_on' => 'my-addon-entitlement-slug',        // your add-on's entitlement slug
                'render' => function ( int $episode_id, int $show_id, array $args ): string {
                    $label = $args['label'] ?? '';               // {my_cue label="Cold open"}
                    $cue   = my_cue_for( $episode_id, $label );  // your own lookup
                    return null === $cue ? '' : '<p>' . esc_html( $cue ) . '</p>';
                },
            ],
        ];
    }, 10, 2 );
} );
