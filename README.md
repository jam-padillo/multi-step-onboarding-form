# Custom WordPress Onboarding Form


## Overview

The Multi-step Multi-location Onboarding Form component provides a secure multi-step onboarding workflow embedded directly into a custom WordPress theme.

## Component Structure

The component should be installed using the following structure:

```text
theme/
├── page-onboarding.php
├── assets/
│   ├── css/
│   │   └── onboarding.css
│   └── js/
│       └── onboarding-form.js
├── inc/
│   └── onboarding-api.php
└── functions.php
```

## Installation

1. Add Page Template
    - Copy page-onboarding.php into the theme root directory. This creates a new WordPress page template: Template Name: Multi Location Onboarding

2. Add JavaScript and CSS Files
    - Copy onboarding.js into the theme folder assets/js/onboarding-form.js. This controls Step navigation, location repeater, form validation, AJAX submission, and success/error messages.
    - Copy onboarding.css into the theme folder assets/css/onboarding.css. This controls the styling and appearance of the page.

3. Add API Handler
    - Copy onboarding-api.php into the theme folder inc/onboarding-api.php. This handles REST API registration, Nonce verification, Data validation, Sanitization, CRM/HubSpot communication

4. Load Component in functions.php
    - Add the API file to the top of functions.php: 

    ```php
        <?php
            require_once get_template_directory() . '/inc/onboarding-api.php';
        ?>
    ```

5. Configure WordPress Assets
    - Add the script loaded to functions.php

    ```php
        <?php

        function onboarding_scripts() {
            if (is_page_template('page-onboarding.php')) {
                wp_enqueue_script(
                    'onboarding-js',
                    get_template_directory_uri() . '/assets/js/onboarding-form.js',
                    [],
                    '1.0',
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

        ?>
    ```

6. HubSpot Configuration
    - I use HubSpot as the CRM in this assessment
    - The HubSpot API token must never be stored inside theme files or JavaScript. The token should be stored in: wp-config.php
    
    ```php
        <?php
            define(
                'HUBSPOT_ACCESS_TOKEN',
                'YOUR_HUBSPOT_PRIVATE_APP_TOKEN'
            );
        ?>
    ```

7. Create WordPress Page
    - Go to WordPress Admin → Pages → Add New
    - Create Onboarding Page
    - Under Page Attributes select Template: Multi Location Onboarding
    - Publish the page
    - Example URL: https://example.com/onboarding/


## Architecture

```text
page-onboarding.php
    |
    |
JavaScript Fetch API
    |
    |
WordPress REST Endpoint
    |
    |
CRM Webhook/HubSpot Webhook
```

## Security

Implemented:

- WordPress Nonces
- Input sanitization
- Server-side validation
- Output escaping


## Troubleshooting


### Form does not submit

Check:

- Browser console
- REST API permissions
- Nonce validity


### CRM webhook fails

Check:

- wp_remote_post response
- CRM endpoint
- Authentication headers

