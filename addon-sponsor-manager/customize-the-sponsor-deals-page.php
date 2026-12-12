<?php
// Put a sponsor deals page on your site, and customize it

// On every deals page, add a line under each card for a sponsor in the Software & Apps category.
add_action( 'benecaster_sponsor_manager_after_deal_card', function ( array $sponsor, array $show_ids ): void {
    if ( 'software-apps' === ( $sponsor['category']['slug'] ?? '' ) ) {
        echo '<p class="my-deal-note">' . esc_html__( 'Free trial included.', 'my-theme' ) . '</p>';
    }
}, 10, 2 );

// Leave a sponsor off one site's deals pages without switching it off everywhere.
add_filter( 'benecaster_sponsor_manager_deal_card_output', function ( string $html, array $sponsor ): string {
    return 'Acme Coffee' === $sponsor['company'] ? '' : $html;
}, 10, 2 );
