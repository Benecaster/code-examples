<?php
// Read the CRM Sync — HubSpot settings, and switch it on for a show

// From PHP, as an administrator: is HubSpot connected, and where does each field go?
$settings = rest_do_request( new WP_REST_Request( 'GET', '/benecaster-crm-hubspot/v1/settings' ) )->get_data();

foreach ( $settings['mappings'] as $mapping ) {
    error_log( $mapping['label'] . ' → ' . $mapping['property'] );
}

// Switch the add-on on for show 12.
$request = new WP_REST_Request( 'POST', '/benecaster/v1/addons/activation' );
$request->set_body_params( [ 'show_id' => 12, 'addon_slug' => 'benecaster-addon-crm-hubspot', 'enabled' => true ] );
rest_do_request( $request );
