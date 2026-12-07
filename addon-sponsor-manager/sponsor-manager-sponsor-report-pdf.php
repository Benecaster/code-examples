<?php
// Download a sponsor's report as a PDF from code, or change the page it is made from

// Add your network's terms to the foot of every sponsor report PDF.
add_filter( 'benecaster_sponsor_manager_report_pdf_html', function ( string $html, array $report ): string {
    $terms = '<p style="font-size:8pt;color:#555">' . esc_html__( 'Downloads are counted under our network terms, section 4.', 'my-network' ) . '</p>';
    return str_replace( '</body>', $terms . '</body>', $html );
}, 10, 2 );
