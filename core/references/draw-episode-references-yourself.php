<?php
// Draw an episode's references yourself

$episode_id = get_the_ID();
$show_id    = (int) wp_get_post_parent_id( $episode_id );

if ( benecaster_user_can_access_episode( $episode_id, $show_id, get_current_user_id() ) ) {
    foreach ( benecaster_get_episode_references( $episode_id ) as $ref ) {
        echo '' !== $ref['url']
            ? '<a href="' . esc_url( $ref['url'] ) . '">' . esc_html( $ref['label'] ) . '</a>'
            : esc_html( $ref['label'] );
    }
}
