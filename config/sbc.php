<?php

/**
 * Business facts that appear on more than one page. Every policy page, form,
 * email and admin screen reads them from here, so they cannot drift apart.
 */
return [

    'company' => 'SBC Trade Solutions LLP',

    'returns' => [
        // How long after delivery a buyer may report a defect. A report made exactly at the
        // limit is still in time. Changing this value updates the return policy, the terms,
        // the return form, the confirmation email and the staff guidance together.
        'report_window_hours' => (int) env('SBC_RETURN_WINDOW_HOURS', 48),

        'evidence' => [
            'max_files' => 5,
            'max_kb' => 5120,
            'extensions' => ['jpg', 'jpeg', 'png', 'webp', 'pdf'],
        ],
    ],

    'support' => [
        // Staff inbox that is told about new contact messages, returns, inquiries and samples.
        // Leave empty to rely on the admin queues only.
        'staff_inbox' => env('SBC_STAFF_INBOX'),

        'phone' => '+91 9068999721',
        'phone_link' => '+919068999721',

        'teams' => [
            'general' => [
                'label' => 'General & sales',
                'email' => 'sellerbuyerclub@gmail.com',
                'hours' => 'Monday – Friday, 9:00 AM – 7:00 PM IST',
                'response' => 'Email replies within 24 hours',
            ],
            'returns' => [
                'label' => 'Returns & exchanges',
                'email' => 'sellerbuyerclub@gmail.com',
                'hours' => 'Monday – Saturday, 9:00 AM – 8:00 PM IST',
                'response' => 'Email replies within 2 hours, during business hours',
            ],
            'legal' => [
                'label' => 'Legal & terms',
                'email' => 'sellerbuyerclub@gmail.com',
                'hours' => 'Monday – Friday, 10:00 AM – 6:00 PM IST',
                'response' => null,
            ],
            'privacy' => [
                'label' => 'Privacy & data',
                'email' => 'sellerbuyerclub@gmail.com',
                'hours' => 'Monday – Friday, 9:00 AM – 6:00 PM IST',
                'response' => null,
            ],
        ],
    ],

    // Real profile addresses only. A channel left empty is not shown on the site.
    'social' => [
        'linkedin' => ['label' => 'LinkedIn', 'icon' => 'bi-linkedin', 'url' => env('SBC_LINKEDIN_URL')],
        'x' => ['label' => 'X', 'icon' => 'bi-twitter-x', 'url' => env('SBC_X_URL')],
        'facebook' => ['label' => 'Facebook', 'icon' => 'bi-facebook', 'url' => env('SBC_FACEBOOK_URL')],
        'instagram' => ['label' => 'Instagram', 'icon' => 'bi-instagram', 'url' => env('SBC_INSTAGRAM_URL')],
    ],

    'imports' => [
        'max_kb' => 5120,
        'max_rows' => 500,
    ],
];
