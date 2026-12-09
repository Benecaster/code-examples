<?php
// Put a show's artwork on your own page, report or email

function my_plugin_show_header( int $show_id ): string {
    $artwork = benecaster_get_show_artwork( $show_id );
    if ( '' === $artwork ) {
        $artwork = plugins_url( 'images/placeholder.png', __FILE__ ); // Benecaster has no default artwork.
    }
    return sprintf(
        '<img src="%s" alt="%s" width="160" height="160">',
        esc_url( $artwork ),
        esc_attr( get_the_title( $show_id ) )
    );
}
