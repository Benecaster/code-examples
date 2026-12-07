<?php
// Read or set one episode's references display style

// Every episode tagged 'gear' shows its references as cards, as it is saved.
add_action( 'save_post_benecaster_episode', function ( int $episode_id ): void {
    if ( has_tag( 'gear', $episode_id ) ) {
        update_post_meta( $episode_id, '_benecaster_bibliography_style', 'cards' );
    }
} );

// Note each change made from the episode editor.
add_action( 'benecaster_show_notes_bibliography_after_episode_style_save', function ( int $episode_id, string $new, string $old ): void {
    error_log( sprintf( 'Episode %d references style: %s -> %s', $episode_id, '' === $old ? 'show' : $old, '' === $new ? 'show' : $new ) );
}, 10, 3 );
