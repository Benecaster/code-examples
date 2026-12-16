<?php
// Change the buyer's Your Purchases section on the account page

// Add a "Listen in your app" hint after the section on show 12 only.
add_filter( 'benecaster_episode_sales_account_purchases_output', function ( string $html, int $show_id, int $user_id ): string {
    return 12 === $show_id && '' !== $html ? $html . '<p>Pull to refresh in your podcast app to see new purchases.</p>' : $html;
}, 10, 3 );
