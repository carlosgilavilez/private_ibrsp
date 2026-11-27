<?php

return [
    'demo' => (bool) env('IBRSP_DEMO', false),
    'review' => (bool) env('IBRSP_REVIEW', false),
    'directory_hidden_emails' => array_values(array_filter(array_map('trim', explode(',', (string) env('IBRSP_DIRECTORY_HIDDEN_EMAILS', ''))))),
    'admin_email' => env('IBRSP_ADMIN_EMAIL'),
    'admin_password' => env('IBRSP_ADMIN_PASSWORD'),
    'member_password' => env('IBRSP_MEMBER_PASSWORD'),
    'ebd_drive_url' => env('IBRSP_EBD_DRIVE_URL'),
    'prayer_form_url' => env('IBRSP_PRAYER_FORM_URL'),
    'website' => 'https://reformadasp.org/',
    'version' => '0.1.0',
    'public_path' => env('IBRSP_PUBLIC_PATH'),
];
