<?php
// Choose an episode's Circle discussion post from code, and read the post's address

// Read the discussion address for an episode, e.g. for your own email or page.
$url = get_post_meta( $episode_id, '_benecaster_circle_discussion_url', true ); // '' until the post is made
