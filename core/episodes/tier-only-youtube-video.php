<?php
// Give paying members an unlisted YouTube video while the public sees the public one

add_filter( 'benecaster_episode_website_video_url', function ( string $url, int $episode_id, int $show_id, ?string $tier_slug = null ): string {
    if ( null === $tier_slug ) {
        return $url; // A visitor, a free member or the public tier: the stored Video URL.
    }
    $members_cut = (string) get_post_meta( $episode_id, 'my_members_video_url', true );
    return '' !== $members_cut ? $members_cut : $url;
}, 10, 4 );
