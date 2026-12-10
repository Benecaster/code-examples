<?php
// Start an email from the show's branding

$show_id = 12;
$style   = sprintf(
    'font-family: %1$s; color: %2$s;',
    benecaster_get_email_font_family( $show_id ),
    benecaster_get_email_text_color( $show_id )
);
$button  = sprintf(
    '<a href="%1$s" style="background: %2$s; color: #ffffff; padding: 12px 20px; border-radius: 6px; text-decoration: none;">%3$s</a>',
    esc_url( $listen_url ),
    esc_attr( benecaster_get_email_accent( $show_id ) ),
    esc_html__( 'Listen now', 'my-plugin' )
);
$html    = '<div style="' . esc_attr( $style ) . '">' . $intro_html . $button . '</div>';
