<?php
// Read or replace a person's own My Calendar URL, and add their own work to it

// Put the person's own tasks on their My calendar.
add_filter( 'benecaster_content_calendar_my_calendar_events', function ( array $events, int $show_id, int $user_id ): array {
    foreach ( my_addon_tasks_assigned_to( $user_id, $show_id ) as $task ) {
        $events[] = [
            'uid'         => 'my-addon-task-' . $task->id . '@' . wp_parse_url( home_url(), PHP_URL_HOST ),
            'summary'     => sprintf( 'Task: %s', $task->title ),
            'description' => $task->notes,
            'date'        => $task->due_date,      // Y-m-d, the site's day
            'time'        => $task->due_time,      // H:i in the site's time zone, or null for all day
            'url'         => '',
            'cancelled'   => false,
            'stamp'       => $task->updated_at_utc, // Y-m-d H:i:s, UTC
        ];
    }
    return $events;
}, 10, 3 );
