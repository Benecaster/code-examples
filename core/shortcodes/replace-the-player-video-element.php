<?php
// Replace the episode player's video with your own player

add_filter( 'benecaster_episode_video_html', function ( string $html, int $episode_id, int $show_id, string $context, string $url ): string {
    wp_enqueue_script( 'my-plyr' );
    $preload = in_array( $context, [ 'card', 'list' ], true ) ? 'none' : 'metadata';
    return '<video class="my-plyr" playsinline controls preload="' . esc_attr( $preload ) . '" src="' . esc_url( $url ) . '"></video>';
}, 10, 5 );
