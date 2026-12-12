<?php
// Chart a show's Patreon and Supercast scorecard beside its subscribers

add_action( 'rest_api_init', function () {
    register_rest_route( 'my-analytics/v1', '/shows/(?P<id>\d+)/scorecard', [
        'methods'             => 'GET',
        'permission_callback' => fn() => current_user_can( 'manage_options' ),
        'callback'            => function ( WP_REST_Request $request ) {
            $show_id = (int) $request['id'];
            $from    = gmdate( 'Y-m-d', strtotime( '-90 days' ) );
            $rows    = benecaster_get_scorecard_history( $show_id, [ 'date_from' => $from ] ); // UTC days, inclusive

            $lines = [];
            foreach ( [ 'patreon', 'supercast' ] as $platform ) {
                $by_day = [];
                foreach ( $rows as $row ) {
                    if ( $platform === $row['platform'] ) {
                        $by_day[ $row['date'] ] = $row['count'];
                    }
                }
                if ( [] === $by_day ) {
                    continue; // No scorecard in the range: no line at all.
                }
                $points = [];
                for ( $t = strtotime( $from ); $t <= time(); $t += DAY_IN_SECONDS ) {
                    $day      = gmdate( 'Y-m-d', $t );
                    $points[] = [ 'date' => $day, 'count' => $by_day[ $day ] ?? null ]; // null = a gap, never 0.
                }
                $lines[ $platform ] = $points;
            }

            return [
                'lines' => $lines,
                // Today's state, to label the line "expired" or "entered manually".
                'now'   => benecaster_get_scorecard_summary( $show_id )['platforms'],
            ];
        },
    ] );
} );
