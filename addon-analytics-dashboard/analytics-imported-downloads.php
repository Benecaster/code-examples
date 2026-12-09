<?php
// Read the download counts a podcaster imported from other platforms

$imported = function_exists( 'benecaster_analytics_get_imported_downloads' )
    ? benecaster_analytics_get_imported_downloads( $show_id, [ 'episode_id' => $episode_id, 'date_from' => '2026-01-01', 'date_to' => '2026-01-31' ] )
    : [];

// [ 11 => [ [ 'source' => 'spotify', 'label' => 'Spotify', 'date_from' => '2026-01-01', 'date_to' => '2026-01-31', 'count' => 120, 'within_range' => true ],
//           [ 'source' => 'other-amazon-music', 'label' => 'Amazon Music', 'date_from' => '2026-01-15', 'date_to' => '2026-02-15', 'count' => 90, 'within_range' => false ] ] ]
foreach ( $imported[ $episode_id ] ?? [] as $entry ) {
    $line = sprintf( '%s (imported): %s', $entry['label'], number_format_i18n( $entry['count'] ) );
    if ( ! $entry['within_range'] ) {
        $line .= sprintf( ' — %s to %s', $entry['date_from'], $entry['date_to'] ); // the count's own days, not yours
    }
}
