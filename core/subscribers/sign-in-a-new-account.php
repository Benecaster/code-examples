<?php
// Create and sign in a buyer's account from your own form

register_rest_route( 'my-shop/v1', '/account', [
    'methods'             => 'POST',
    'permission_callback' => '__return_true',
    'callback'            => function ( WP_REST_Request $request ) {
        $email    = sanitize_email( (string) $request['email'] );
        $password = (string) $request['password'];

        $invalid = benecaster_check_signup_password( $password );
        if ( $invalid ) {
            return $invalid; // 400, with a message ready for the form.
        }
        if ( email_exists( $email ) ) {
            return new WP_Error( 'my_shop_account_exists', __( 'Please sign in first.', 'my-shop' ), [ 'status' => 409 ] );
        }

        $user_id = wp_insert_user( [ 'user_login' => $email, 'user_email' => $email, 'user_pass' => $password ] );
        if ( is_wp_error( $user_id ) ) {
            return $user_id;
        }

        $nonce = benecaster_sign_in_new_account( $user_id );
        return is_wp_error( $nonce ) ? $nonce : [ 'nonce' => $nonce ];
    },
] );
