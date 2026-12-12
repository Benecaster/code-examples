<?php
// Read or set a show's tier-video switch and an episode's video per paid tier from code, as the show's Video page and the episode's Video tab do

// Tell the editors in Slack whenever an episode's video for a paid tier is added or removed.
add_action( 'benecaster_video_podcast_enhanced_after_tier_videos_change', function ( int $episode_id, array $videos, array $previous ): void {
    foreach ( array_keys( $videos + $previous ) as $tier ) {
        $now = $videos[ $tier ]['url'] ?? '';
        if ( $now !== ( $previous[ $tier ]['url'] ?? '' ) ) {
            my_slack_post( sprintf( '%s: the %s video is now %s.', get_the_title( $episode_id ), $tier, '' === $now ? 'the episode’s own' : $now ) );
        }
    }
}, 10, 3 );
