<?php
// Change Video Podcast Enhanced's player for a locked visitor's video preview

// Say how long a span preview is, in a line under the preview.
add_filter( 'benecaster_video_podcast_enhanced_preview_player_html', function ( string $html, array $preview ): string {
    if ( $preview['end'] <= $preview['start'] ) {
        return $html; // A separate clip: no span.
    }
    $note = sprintf( '<p class="my-preview-length">%s</p>', esc_html( sprintf( __( 'A %d-second preview', 'my-theme' ), $preview['end'] - $preview['start'] ) ) );
    return $html . $note; // After the whole preview box: never inside it, where the hidden end card is.
}, 10, 2 );
