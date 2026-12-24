<?php
// Let a team member work on a show's transcripts, or check Edit transcripts and Request transcription yourself

// Offer your own "Send for transcription" button only to people who may spend the podcaster's money on this show.
if ( function_exists( 'benecaster_user_can' ) && benecaster_user_can( 'benecaster_transcription_request', $show_id ) ) {
    // …draw the button; it still asks "Transcribe with {provider}? This is charged to your account." before posting
    // to POST /benecaster-transcription/v1/shows/{show_id}/episodes/{episode_id}/transcription.
}
