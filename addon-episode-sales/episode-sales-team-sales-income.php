<?php
// Let a team member see a show's Episode Sales figures, or check that permission in your own code

// Show a "this month's sales" link in your own Hub section only to people who can read them.
if ( function_exists( 'benecaster_user_can' ) && benecaster_user_can( 'benecaster_episode_sales_view_income', $show_id ) ) {
    printf( '<a href="%s">%s</a>', esc_url( admin_url( 'admin.php?page=benecaster#/hub' ) ), esc_html__( 'See sales', 'my-plugin' ) );
}
