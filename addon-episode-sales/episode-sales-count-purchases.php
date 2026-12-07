<?php
// Count a buyer's purchases on a show

if ( function_exists( 'benecaster_episode_sales_count_purchases' )
    && benecaster_episode_sales_count_purchases( get_current_user_id(), 12 ) >= 3 ) {
    echo '<p>Thanks for being one of our best supporters.</p>';
}
