<?php
// Match every Benecaster surface to your brand with the --benecaster-* variables

// The same :root rule, added from a theme or plugin. It is attached to the variables'
// stylesheet (handle benecaster-tokens), so it prints only where Benecaster's styles do.
add_action( 'wp_enqueue_scripts', function (): void {
    wp_add_inline_style( 'benecaster-tokens', ':root {
        --benecaster-accent: #c2410c;
        --benecaster-card-radius: 0;
        --benecaster-button-radius: 999px;
        --benecaster-font: "Source Serif 4", serif;
    }' );
} );
