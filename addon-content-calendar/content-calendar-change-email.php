<?php
// Read or set a person's daily change email, and change or stop it

// Mark the daily change email as internal in its subject.
add_filter( 'benecaster_email_subject_content_calendar_changes', function ( string $subject ): string {
    return '[Team] ' . $subject;
} );
