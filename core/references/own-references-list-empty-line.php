<?php
// Show the podcaster's "no references" line in a references list you draw yourself

function my_theme_references( int $episode_id ): string {
    $show_id = (int) wp_get_post_parent_id( $episode_id );
    if ( ! benecaster_user_can_access_episode( $episode_id, $show_id, get_current_user_id() ) ) {
        return '';
    }

    $rows = benecaster_get_episode_references( $episode_id );
    if ( [] === $rows ) {
        $line = benecaster_get_episode_references_empty_text( $episode_id, $show_id );
        return '' === $line ? '' : '<p class="my-references-empty">' . esc_html( $line ) . '</p>';
    }

    $items = array_map(
        static fn( array $r ): string => '' !== $r['url']
            ? sprintf( '<li><a href="%s">%s</a></li>', esc_url( $r['url'] ), esc_html( $r['label'] ) )
            : '<li>' . esc_html( $r['label'] ) . '</li>',
        $rows
    );
    return '<ul class="my-references">' . implode( '', $items ) . '</ul>';
}
