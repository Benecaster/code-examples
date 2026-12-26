<?php
// Add, change or remove rows in a show's Content Calendar spreadsheets

add_filter( 'benecaster_content_calendar_spreadsheet_rows', function ( array $rows, int $show_id, string $sheet ): array {
    if ( 'items' !== $sheet ) {
        return $rows;
    }
    foreach ( my_sponsor_deadlines( $show_id ) as $deadline ) {
        $rows[] = [
            'type'         => 'Sponsor read',
            'title'        => $deadline->sponsor,
            'status'       => 'Planned',
            'publish_date' => $deadline->date, // Site time, YYYY-MM-DD.
        ];
    }
    return $rows;
}, 10, 3 );
