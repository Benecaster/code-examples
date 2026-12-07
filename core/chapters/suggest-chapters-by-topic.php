<?php
// Answer the paid By topic chapter suggestions

// 1. Offer the entry only where you can answer for this episode.
add_filter( 'benecaster_chapter_topic_suggest_available', function ( bool $available, int $episode_id ): bool {
    return $available || my_can_segment_by_topic( $episode_id );
}, 10, 2 );

// 2. Where you can't, say why. Shown under the greyed-out entry in place
//    of Benecaster's "Needs the AI Search add-on switched on for this show."
add_filter( 'benecaster_chapter_topic_suggest_unavailable_reason', function ( string $reason, int $episode_id ): string {
    if ( '' !== $reason ) {
        return $reason; // Another plugin already explained.
    }
    if ( ! my_has_finished_transcript( $episode_id ) ) {
        return __( 'Needs a finished transcript for this episode.', 'my-plugin' );
    }
    return $reason;
}, 10, 2 );

// 3. Say roughly what one run costs. Shown before anything is sent.
add_filter( 'benecaster_chapter_topic_suggest_cost_note', function ( string $note, int $episode_id ): string {
    $cents = my_estimate_topic_run_cents( $episode_id );
    return sprintf( 'About $%s with your own API key.', number_format_i18n( $cents / 100, 2 ) );
}, 10, 2 );

// 4. The answer. Runs only after the podcaster confirmed.
add_filter( 'benecaster_chapter_autosuggest_by_topic', function ( array $chapters, int $episode_id, WP_Post $post ): array {
    $sections = my_segment_by_topic( $episode_id ); // [ [ 'start' => 0, 'title' => 'Opening' ], … ]
    foreach ( $sections as $section ) {
        $chapters[] = [
            'timestamp' => gmdate( 'H:i:s', (int) $section['start'] ),
            'title'     => $section['title'],
        ];
    }
    return $chapters;
}, 10, 3 );
