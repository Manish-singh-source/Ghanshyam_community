<?php
/**
 * Site configuration — TEMPLATE.
 *
 * Copy this file to config/config.php and fill in the values for that machine.
 * config/config.php is not stored in Git (it holds passwords); this template is.
 * Never put real passwords in this file.
 */
return [
    // Public base URL used for card links, QR codes, emails and sitemap (no trailing slash).
    // Leave empty to auto-detect from the request (fine for local XAMPP).
    // Live server example: 'https://technofra.com'
    'app_url'   => '',

    'db' => [
        'host'    => '127.0.0.1',
        'port'    => 3306,
        'name'    => 'ghanshyam_community',
        'user'    => 'root',          // live server: a dedicated DB user, not root
        'pass'    => '',              // live server: that user's password
        'charset' => 'utf8mb4',
    ],

    // Show PHP errors. true for local testing, false on the live server.
    'debug' => true,

    'mail' => [
        // false = write emails to storage/logs/mail.log instead of sending (local testing).
        // Live server: true.
        'enabled'   => false,
        'from'      => 'no-reply@technofra.com',
        'from_name' => 'Technofra Community',
    ],

    'sms' => [
        // No gateway yet: messages are written to storage/logs/sms.log.
        'enabled' => false,
    ],

    // Rate limits for public forms: max submissions per IP per window (seconds).
    'rate_limit' => ['max' => 8, 'window' => 3600],

    'upload' => [
        'image_max' => 2 * 1024 * 1024,   // 2 MB (photos, logos, gallery)
        'proof_max' => 5 * 1024 * 1024,   // 5 MB (business proof)
        'image_max_px' => 1400,           // images are resized + recompressed on upload
    ],

    'per_page' => 12,
];
