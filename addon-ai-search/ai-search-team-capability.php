<?php
// Let a team member search a show's back catalog, or check Search the back catalog yourself

// Offer your own "Find a past episode" link only to people who may search this show's back catalog.
if ( function_exists( 'benecaster_user_can' ) && benecaster_user_can( 'benecaster_ai_search_use_panel', $show_id ) ) {
    // …the link may call GET /benecaster-ai-search/v1/panel/search?q=…&show_ids={$show_id} with the X-WP-Nonce header.
}
