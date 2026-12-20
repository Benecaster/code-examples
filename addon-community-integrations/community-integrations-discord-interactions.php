<?php
// Answer your own slash command in a show's Discord server, through the show's Interactions Endpoint URL

// Answer /hello in any show's server where Community Integrations runs.
add_filter( 'benecaster_community_discord_interaction_response', function ( array $answer, array $interaction, int $show_id ): array {
    if ( 'hello' !== ( $interaction['data']['name'] ?? '' ) ) {
        return $answer;
    }

    return [
        'type' => 4,
        'data' => [ 'content' => sprintf( 'Hello from %s.', get_the_title( $show_id ) ), 'flags' => 64 ],
    ];
}, 10, 3 );
