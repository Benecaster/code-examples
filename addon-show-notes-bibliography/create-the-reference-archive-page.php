<?php
// Make a show's reference archive page from your own code

// Put every new archive page under a "Resources" parent page.
add_action( 'benecaster_show_notes_bibliography_after_archive_page_create', function ( int $page_id, int $show_id ): void {
    $parent = get_page_by_path( 'resources' );
    if ( $parent instanceof WP_Post ) {
        wp_update_post( [ 'ID' => $page_id, 'post_parent' => $parent->ID ] );
    }
}, 10, 2 );
