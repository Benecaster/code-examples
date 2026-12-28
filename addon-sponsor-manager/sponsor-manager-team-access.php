<?php
// Let a team member work with sponsors without seeing what they pay

// In your own admin tool: link to the Sponsors screen for people who may open it,
// and mention rates only to people who may see them.
if ( function_exists( 'benecaster_user_can' )
    && benecaster_user_can( 'benecaster_sponsor_manager_view_sponsors', $show_id ) ) {
    printf(
        '<a href="%s">%s</a>',
        esc_url( benecaster_get_admin_url( '/sponsors', $show_id ) ),
        esc_html__( 'Open this show’s sponsors', 'my-plugin' )
    );

    if ( benecaster_user_can( 'benecaster_sponsor_manager_view_income', $show_id ) ) {
        echo ' ' . esc_html__( 'Rates and CPM are in the sponsor report.', 'my-plugin' );
    }
}
