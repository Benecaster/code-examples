<?php
// Keep a cross-promoted podcast off a show's Recommended Shows

// Never add cross-promoted podcasts to Recommended Shows automatically.
add_filter( 'benecaster_sponsor_manager_add_to_recommended_shows', '__return_false' );

// Or, instead of the line above, add them on show 42 only:
// add_filter( 'benecaster_sponsor_manager_add_to_recommended_shows', function ( bool $add, int $show_id ): bool {
//     return 42 === $show_id ? $add : false;
// }, 10, 2 );
