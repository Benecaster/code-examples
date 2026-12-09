<?php
// Charge and show amounts in the show's own currency

$currency = benecaster_get_show_currency( $show_id ); // 'USD' when never set, never ''

// Amounts are minor units in that currency: cents for USD, none for JPY, thousandths for KWD.
// Let Benecaster write them, so they follow the show's How amounts appear choice ($12.00 or USD 12.00).
echo esc_html( benecaster_format_amount( $amount_minor, $currency, $show_id, 'site' ) );
