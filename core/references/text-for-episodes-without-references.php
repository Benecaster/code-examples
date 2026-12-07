<?php
// Say something on an episode with no references

add_filter( 'benecaster_episode_references_empty_text', function ( string $text, int $episode_id, int $show_id, string $context ): string {
    if ( '' === $text && 'page' === $context ) {
        return __( 'No links this week. Got a suggestion? Reply to the newsletter.', 'my-theme' );
    }
    return $text;
}, 10, 4 );
