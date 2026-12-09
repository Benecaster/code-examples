<?php
// Style one show's Benecaster surfaces differently from the rest of the site

// The same rule, added from a theme or plugin. It is attached to the variables'
// stylesheet (handle benecaster-tokens), so it prints only where Benecaster's styles do.
add_action( 'wp_enqueue_scripts', function (): void {
    wp_add_inline_style( 'benecaster-tokens', '[data-benecaster-appearance="42"] {
        --benecaster-accent: #15803d;
        --benecaster-button-bg: #15803d;
        --benecaster-badge-text: #15803d;
        --benecaster-card-radius: 0;
    }' );
} );
