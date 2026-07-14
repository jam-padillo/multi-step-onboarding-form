<?php

require_once get_template_directory() . '/inc/onboarding-api.php';

function onboarding_scripts() {
    if (is_page_template('page-onboarding.php')) {
        wp_enqueue_script(
            'onboarding-js',
            get_template_directory_uri() . '/assets/js/onboarding-form.js',
            [],
            time(),
            true
        );

        wp_enqueue_style(
            'onboarding-css',
            get_template_directory_uri()
            . '/assets/css/onboarding.css',
            [],
            '1.0'
        );

        wp_localize_script(
            'onboarding-js',
            'onboardingData',
            [
                'endpoint' => rest_url('custom/v1/onboarding'),
                'nonce' => wp_create_nonce('wp_rest'),
            ]
        );
    }
}
add_action('wp_enqueue_scripts', 'onboarding_scripts');