<?php
// Read or change a show's customers by purchase count

// Leave out of the view anyone who bought only once.
add_filter( 'benecaster_episode_sales_customer_counts', function ( array $counts, int $show_id ): array {
    $counts['groups']    = array_values( array_filter( $counts['groups'], fn ( array $g ): bool => $g['purchases'] > 1 ) );
    $counts['customers'] = array_sum( array_column( $counts['groups'], 'customers' ) );
    return $counts;
}, 10, 2 );
