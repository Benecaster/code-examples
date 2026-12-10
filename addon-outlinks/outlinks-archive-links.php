<?php
// Track the links on a page that lists a show's references without an episode

// $rows: the show's references, each with its library item's reference_id.
$rows = apply_filters( 'benecaster_episode_references', $rows, 0, $show_id, 'archive' );

foreach ( $rows as $row ) {
    printf( '<li><a href="%s">%s</a></li>', esc_url( $row['url'] ), esc_html( $row['label'] ) );
}
