<?php
// Put a show's Discord and Circle on any page with Community Integrations' shortcodes

// Hide the Circle highlights on a show's pages while a moderator reviews them.
add_filter( 'benecaster_community_circle_highlights_output', function ( string $html, int $show_id ): string {
    return get_post_meta( $show_id, 'my_hide_circle_highlights', true ) ? '' : $html;
}, 10, 2 );
