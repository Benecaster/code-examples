<?php
// Draw a button in an add-on's email that matches Benecaster's

$accent = benecaster_get_email_accent( $show_id );

$html = sprintf(
    '<p><a href="%1$s" style="%2$s">%3$s</a><a href="%4$s" style="%5$s">%6$s</a></p>',
    esc_url( $listen_url ),
    esc_attr( benecaster_email_button_style( $accent, 'margin-right:8px;' ) ),
    esc_html__( 'Listen now', 'my-addon' ),
    esc_url( $notes_url ),
    esc_attr( benecaster_email_link_style( $accent ) ),
    esc_html__( 'Read the show notes', 'my-addon' )
);

benecaster_mail( $show_id, $to, $subject, $html );
