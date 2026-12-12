<?php
// Let a guest play a draft from a private link

// The page your link opens holds [benecaster_player episode_id="123"].
add_filter( 'benecaster_episode_preview_access', function ( bool $allowed, WP_Post $episode ): bool {
    $token = isset( $_GET['my_preview'] ) ? sanitize_text_field( wp_unslash( $_GET['my_preview'] ) ) : '';
    return $allowed || ( '' !== $token && my_plugin_preview_token_is_valid( $token, $episode->ID ) );
}, 10, 2 );
