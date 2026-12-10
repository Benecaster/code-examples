<?php
// Use a listener's answers to your show's own questions

add_shortcode( 'my_shoutout_name', function ( $atts ): string {
    $show_id = (int) ( $atts['show_id'] ?? 0 );
    $user_id = get_current_user_id();
    if ( ! $show_id || ! $user_id ) {
        return '';
    }
    $answers = benecaster_get_listener_fields( $user_id, $show_id );
    $say     = trim( (string) ( $answers['name_pronunciation'] ?? '' ) );
    return '' === $say ? '' : esc_html( sprintf( 'We will say your name as "%s".', $say ) );
} );
