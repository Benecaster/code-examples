<?php
// Restyle Show Notes Bibliography's references list from your theme

// Save as {theme}/benecaster/benecaster-bibliography/references.php (child theme first, then parent).
// Values are raw: escape them here.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$my_disclosure = static function () use ( $disclosure ): void {
    if ( '' !== $disclosure ) {
        printf( '<p class="my-disclosure">%s</p>', esc_html( $disclosure ) );
    }
};

echo '<section class="my-reading-list">';
if ( 'below' !== $disclosure_placement ) {
    $my_disclosure(); // This template prints an inline disclosure above the list too.
}
if ( '' !== $heading ) {
    printf( '<h2>%s</h2>', esc_html( $heading ) );
}
if ( [] === $sections && '' !== $empty_text ) {
    printf( '<p>%s</p>', esc_html( $empty_text ) );
}
foreach ( $sections as $section ) {
    if ( '' !== $section['name'] ) {
        printf( '<h3>%s</h3>', esc_html( $section['name'] ) );
    }
    echo '<ul>';
    foreach ( $section['references'] as $ref ) {
        $title = esc_html( $ref['title'] );
        if ( '' !== $ref['url'] ) {
            // $ref['url'], never the library's stored URL: Outlinks' tracked link arrives here.
            $title = sprintf(
                '<a href="%s"%s%s>%s</a>',
                esc_url( $ref['url'] ),
                '' !== $ref['rel'] ? ' rel="' . esc_attr( $ref['rel'] ) . '"' : '',
                $ref['new_tab'] ? ' target="_blank"' : '',
                $title
            );
        }
        printf(
            '<li><em>%s</em> %s %s</li>',
            esc_html( $ref['type_label'] ),
            $title, // Escaped above.
            esc_html( implode( ', ', $ref['details'] ) )
        );
    }
    echo '</ul>';
}
if ( 'below' === $disclosure_placement ) {
    $my_disclosure();
}
echo '</section>';
