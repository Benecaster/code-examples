<?php
// Add something below an episode's references on every episode page, even when it has none

add_action( 'benecaster_after_episode_references_area', function ( int $episode_id, int $show_id, bool $show_content, bool $can_access ): void {
    if ( ! $show_content ) {
        return; // This visitor can't see the episode's notes.
    }
    $further = get_post_meta( $episode_id, 'my_further_listening', true );
    if ( $further !== '' ) {
        echo '<aside class="my-further-listening">' . esc_html( $further ) . '</aside>';
    }
}, 10, 4 );
