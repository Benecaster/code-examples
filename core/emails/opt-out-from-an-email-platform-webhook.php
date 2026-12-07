<?php
// Opt someone out when they unsubscribe in your email platform

// In wp-config.php: define( 'MY_MAILCHIMP_WEBHOOK_SECRET', '…a long random string…' );

// Which Mailchimp audience belongs to which show (show post IDs).
const MY_MAILCHIMP_LIST_SHOWS = [
    'a1b2c3d4e5' => 123,
];

add_action( 'rest_api_init', function (): void {
    register_rest_route( 'my-site/v1', '/mailchimp-unsubscribe', [
        // Mailchimp checks the URL with a GET when you save the webhook.
        'methods'             => [ 'GET', 'POST' ],
        'permission_callback' => function ( WP_REST_Request $request ): bool {
            return defined( 'MY_MAILCHIMP_WEBHOOK_SECRET' )
                && hash_equals( MY_MAILCHIMP_WEBHOOK_SECRET, (string) $request->get_param( 'secret' ) );
        },
        'callback'            => function ( WP_REST_Request $request ): WP_REST_Response {
            if ( 'POST' !== $request->get_method() || 'unsubscribe' !== $request->get_param( 'type' ) ) {
                return new WP_REST_Response( null, 200 );
            }

            $data    = (array) $request->get_param( 'data' );
            $show_id = MY_MAILCHIMP_LIST_SHOWS[ (string) ( $data['list_id'] ?? '' ) ] ?? 0;
            $email   = sanitize_email( (string) ( $data['email'] ?? '' ) );

            if ( $show_id && $email ) {
                // False when the address has no account on this site, or a
                // filter refused it. Either way, answer 200 so Mailchimp
                // does not keep retrying.
                benecaster_opt_out_email( $email, $show_id, 'broadcast' );
            }

            return new WP_REST_Response( null, 200 );
        },
    ] );
} );
