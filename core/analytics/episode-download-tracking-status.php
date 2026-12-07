<?php
// Say "tracking off" instead of 0 for an untracked episode

function my_report_downloads_cell( int $episode_id, string $from, string $to ): string {
    if ( ! benecaster_is_download_tracking_enabled( $episode_id ) ) {
        return esc_html__( 'Tracking off', 'my-addon' );
    }
    $show_id = (int) wp_get_post_parent_id( $episode_id );
    $total   = benecaster_get_download_total( $show_id, [
        'episode_id' => $episode_id,
        'date_from'  => $from,
        'date_to'    => $to,
    ] );
    return esc_html( number_format_i18n( $total ) );
}
