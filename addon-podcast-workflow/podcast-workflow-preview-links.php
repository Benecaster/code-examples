<?php
// List, make and revoke an episode's preview links, and act when one is made or revoked

// Tell the producer's channel whenever a guest is sent a preview link.
add_action( 'benecaster_podcast_workflow_after_create_preview_link', function ( int $link_id, int $episode_id, array $link ): void {
    my_plugin_post_to_channel( sprintf(
        '%s can hear “%s” until %s.',
        $link['recipient_name'],
        get_the_title( $episode_id ),
        $link['expires_label']
    ) );
}, 10, 3 );
