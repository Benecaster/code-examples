<?php
// Read or set a show's Content Calendar Tier dates color

add_filter( 'benecaster_content_calendar_tier_date_color', function ( string $color, int $show_id ): string {
    return 42 === $show_id ? '#7c2d12' : $color;
}, 10, 2 );
