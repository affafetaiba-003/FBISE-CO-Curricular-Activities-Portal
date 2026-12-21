<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Branding
    |--------------------------------------------------------------------------
    | Replace the logo with the official FBISE emblem supplied by FBISE.
    | Contact details below are placeholders until confirmed by the client.
    */
    'board_name' => env('PORTAL_BOARD_NAME', 'Federal Board of Intermediate and Secondary Education, Islamabad'),
    'portal_name' => env('PORTAL_NAME', 'Sports Management Portal'),
    // Put the official emblem at public/images/fbise-logo.png and it is used everywhere
    // (website header, dashboards, PDFs). Until then the placeholder SVG is shown.
    'logo' => env('PORTAL_LOGO', file_exists(public_path('images/fbise-logo.png')) ? 'images/fbise-logo.png' : 'images/fbise-logo.svg'),
    'main_website' => env('PORTAL_MAIN_WEBSITE', 'https://www.fbise.edu.pk/'),

    'contact' => [
        'address' => env('PORTAL_CONTACT_ADDRESS', 'Address to be confirmed by FBISE Sports Directorate'),
        'phone' => env('PORTAL_CONTACT_PHONE', 'To be confirmed'),
        'email' => env('PORTAL_CONTACT_EMAIL', 'To be confirmed'),
        'map_embed_url' => env('PORTAL_MAP_EMBED_URL'),
    ],

    // Official social media links: leave empty until verified URLs are provided.
    'social' => [
        'facebook' => env('PORTAL_SOCIAL_FACEBOOK'),
        'twitter' => env('PORTAL_SOCIAL_TWITTER'),
        'youtube' => env('PORTAL_SOCIAL_YOUTUBE'),
    ],

    'regions' => [
        'Islamabad Urban', 'Islamabad Rural', 'Rawalpindi', 'Federal Cantonments',
        'Gilgit-Baltistan', 'Azad Jammu & Kashmir', 'Overseas', 'Other',
    ],

    'institute_types' => ['school' => 'School', 'college' => 'College'],
    'institute_categories' => ['boys' => 'Boys', 'girls' => 'Girls', 'coed' => 'Co-educational'],

    'game_categories' => ['individual' => 'Individual', 'team' => 'Team'],
    'game_genders' => ['boys' => 'Boys', 'girls' => 'Girls', 'mixed' => 'Mixed / Open'],
    'game_levels' => ['ssc' => 'SSC (Classes 6–10)', 'hssc' => 'HSSC (Classes 11–12)', 'both' => 'SSC & HSSC'],

    // Which classes count as SSC / HSSC for eligibility checks.
    'level_classes' => [
        'ssc' => ['6', '7', '8', '9', '10'],
        'hssc' => ['11', '12'],
        'both' => ['6', '7', '8', '9', '10', '11', '12'],
    ],

    'reply_types' => [
        'participation' => 'Participation Confirmation',
        'nomination' => 'Team Nomination',
    ],

    'news_categories' => [
        'news' => 'News',
        'announcement' => 'Announcement',
        'notification' => 'Official Notification',
        'event' => 'Sports Event',
    ],

    'security' => [
        'max_login_attempts' => 7,
        'lockout_minutes' => 15,
    ],

    'uploads' => [
        'photo_max_kb' => 2048,
        'document_max_kb' => 5120,
        'document_mimes' => 'pdf,jpg,jpeg,png',
    ],

    'reminder_days_before_deadline' => 2,

    // Turn off to stop email notifications (in-portal notifications always work).
    'mail_notifications' => env('PORTAL_MAIL_NOTIFICATIONS', true),
];
