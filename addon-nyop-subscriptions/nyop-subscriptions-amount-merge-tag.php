<?php
// Put a subscriber's name-your-price amount in an email, or send a different email by amount

// Thank name-your-price members in every email to them. Declare `nyop_thanks` on
// `benecaster_email_merge_tag_catalog` too, or a saved email prints it raw where it is unset.
add_filter( 'benecaster_email_merge_tags', function ( array $tags, string $type, ?int $user_id, ?int $show_id ): array {
    $tags['nyop_thanks'] = '';
    if ( '' === ( $tags['nyop_amount'] ?? '' ) ) {
        return $tags; // Not a name-your-price member of this show, or the add-on is off for it.
    }
    // A later priority than NYOP's (10) sees its value; compare a number you read yourself, never the text.
    $tags['nyop_thanks'] = __( 'Thank you for choosing what you pay.', 'my-plugin' );
    return $tags;
}, 20, 4 );
