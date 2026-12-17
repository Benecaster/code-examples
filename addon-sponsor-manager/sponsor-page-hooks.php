<?php
// Change what a sponsor's public page shows, or add to it

// Show only this show's episodes on sponsor pages.
add_filter( 'benecaster_sponsor_manager_sponsor_page_data', function ( array $data ): array {
    $data['episodes'] = array_values( array_filter( $data['episodes'], fn( array $e ): bool => 42 === $e['show_id'] ) );
    return $data;
} );

// A line under every sponsor page.
add_action( 'benecaster_sponsor_manager_after_sponsor_page', function ( int $sponsor_id ): void {
    echo '<p class="my-sponsor-thanks">' . esc_html__( 'Thank you to our sponsors.', 'my-theme' ) . '</p>';
} );
