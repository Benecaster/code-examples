<?php
// Read or change who a show's repeat buyers are

// Keep staff accounts off the repeat-buyer list.
add_filter( 'benecaster_episode_sales_repeat_buyers', function ( array $people, int $show_id, int $min ): array {
    return array_filter(
        $people,
        fn ( int $purchases, int $user_id ): bool => ! user_can( $user_id, 'edit_posts' ),
        ARRAY_FILTER_USE_BOTH
    );
}, 10, 3 );
