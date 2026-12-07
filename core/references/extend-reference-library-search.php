<?php
// Offer extra matches in the episode editor's reference search

add_filter( 'benecaster_reference_library_search_results', function ( array $results, int $show_id, string $query ): array {
    $ids   = my_addon_reference_ids_by_author( $show_id, $query ); // your own lookup, this show only
    $by_id = array_column( benecaster_get_reference_library( $show_id, [ 'post_status' => 'any' ] ), null, 'id' );

    foreach ( $ids as $id ) {
        if ( isset( $by_id[ $id ] ) ) {
            $results[] = $by_id[ $id ];
        }
    }
    return $results; // one row per id is kept
}, 10, 3 );
