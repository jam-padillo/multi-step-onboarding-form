<?php

add_action('rest_api_init', function () {

    register_rest_route(
        'custom/v1',
        '/onboarding',
        [
            'methods'             => 'POST',
            'callback'            => 'process_onboarding',
            'permission_callback' => 'validate_onboarding_nonce',
        ]
    );

});


function validate_onboarding_nonce(WP_REST_Request $request) {

    $nonce = $request->get_header('X-WP-Nonce');

    return wp_verify_nonce($nonce, 'wp_rest');

}


function process_onboarding(WP_REST_Request $request) {

    $data = $request->get_json_params();

    $raw_name = $data['name'] ?? '';
    $raw_email = $data['email'] ?? '';
    $raw_location = $data['location'] ?? '';


    /*
     * Security validation
     */
    if ($raw_name !== wp_strip_all_tags($raw_name)) {

        return new WP_REST_Response(
            [
                'success' => false,
                'message' => 'Invalid characters detected in the name field.',
            ],
            400
        );

    }


    /*
     * Server-side sanitization
     */
    $name = sanitize_text_field($raw_name);
    $email = sanitize_email($raw_email);
    $location = sanitize_text_field($raw_location);



    /*
     * Validation
     */
    if (empty($name) || empty($email) || empty($location)) {

        return new WP_REST_Response(
            [
                'success' => false,
                'message' => 'All fields are required.',
            ],
            400
        );

    }


    if (!is_email($email)) {

        return new WP_REST_Response(
            [
                'success' => false,
                'message' => 'Invalid email address.',
            ],
            400
        );

    }


    /*
     * Send to HubSpot
     */
    $hubspot_payload = [
        'properties' => [
            'firstname' => $name,
            'email'     => $email,
            'location'  => $location,
        ]
    ];


    $hubspot_response = wp_remote_post(
        'https://api.hubapi.com/crm/v3/objects/contacts',
        [
            'headers' => [
                'Authorization' => 'Bearer ' . HUBSPOT_ACCESS_TOKEN,
                'Content-Type'  => 'application/json',
            ],
            'body' => wp_json_encode($hubspot_payload),
            'timeout' => 15,
        ]
    );


    if (is_wp_error($hubspot_response)) {

        return new WP_REST_Response(
            [
                'success' => false,
                'message' => $hubspot_response->get_error_message(),
            ],
            500
        );

    }


    $status = wp_remote_retrieve_response_code($hubspot_response);


    if ($status >= 400) {

        $error_body = json_decode(
            wp_remote_retrieve_body($hubspot_response),
            true
        );

        return new WP_REST_Response(
            [
                'success' => false,
                'message' => $error_body['message'] ?? 'HubSpot submission failed.',
            ],
            500
        );

    }


    return new WP_REST_Response(
        [
            'success' => true,
            'message' => 'Your onboarding request was submitted successfully.',
        ],
        200
    );

}