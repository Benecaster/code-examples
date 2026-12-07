<?php
// Show your shortcode in an episode email

add_filter( 'benecaster_email_editor_email_shortcodes', function ( array $renderers, int $episode_id, int $show_id ): array {
    $renderers['my_promo'] = function ( array $atts, string $content, string $tag, int $episode_id, int $show_id ): string {
        // Return the words: the description is reduced to plain text afterwards.
        return my_promo_text( (int) ( $atts['id'] ?? 0 ), $show_id );
    };
    return $renderers;
}, 10, 3 );
