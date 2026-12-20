<?php
// Keep one old episode page from redirecting after Switch Over

add_filter( 'benecaster_switch_over_redirect', static function ( string $location, string $kind, string $uri ): string {
    if ( 'page' !== $kind ) {
        return $location;
    }
    $path = untrailingslashit( (string) wp_parse_url( $uri, PHP_URL_PATH ) );
    // Old posts that stay where they are.
    $keep = [ '/2019/05/our-recording-setup' ];
    return in_array( $path, $keep, true ) ? '' : $location;
}, 10, 3 );
