<?php
// Perform a community action on episode publish

// A simplified version of Circle's built-in onEpisodePublished().
public function onEpisodePublished( int $episode_id, int $show_id ): void {
    // 'default' → follow the show's setting, 'create' → always, 'skip' → never.
    $mode     = get_post_meta( $episode_id, '_benecaster_circle_discussion_mode', true ) ?: 'default';
    $settings = $this->settings( $show_id ); // the show's own Circle settings, not show meta

    if ( $mode === 'skip' || ( $mode === 'default' && ! $settings['discussion_enabled'] ) ) { return; }

    $space_id = $settings['discussion_space']; // one space per show; no per-episode space
    if ( ! $space_id ) { return; }

    $post_url = $this->client( $show_id )->createPost( // the show's own Circle credentials
        $space_id,
        // get_the_title() returns HTML (Dave&#8217;s Q&#038;A); this is plain text.
        html_entity_decode( get_the_title( $episode_id ), ENT_QUOTES, 'UTF-8' ),
        get_post_meta( $episode_id, '_benecaster_description_rss', true )
    );

    if ( $post_url ) {
        update_post_meta( $episode_id, '_benecaster_circle_discussion_url', $post_url );
    }
}
