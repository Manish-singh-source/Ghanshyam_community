<?php

/**
 * Installer: creates the database, tables, default categories, settings and the first admin.
 *
 *   php database/install.php           -> install
 *   php database/install.php --demo    -> install + 3 sample live listings and 1 sample card
 *
 * Safe to run again: existing tables/data are kept (CREATE IF NOT EXISTS, INSERT IGNORE).
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Run from the command line: php database/install.php');
}

define('ROOT', dirname(__DIR__));
define('APP', ROOT . '/app');
define('PUBLIC_PATH', ROOT . '/public');
define('STORAGE', ROOT . '/storage');
$GLOBALS['config'] = require ROOT . '/config/config.php';
spl_autoload_register(function (string $class): void {
    if (!str_starts_with($class, 'App\\')) return;
    $file = APP . '/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($file)) require $file;
});
require APP . '/Core/helpers.php';
require APP . '/Core/data.php';

$demo = in_array('--demo', $argv, true);
$c = config('db');

// 1. Database
$pdo = new PDO("mysql:host={$c['host']};port={$c['port']};charset={$c['charset']}", $c['user'], $c['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec("CREATE DATABASE IF NOT EXISTS `{$c['name']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
echo "✓ Database `{$c['name']}` ready\n";

// 2. Tables
$sql = file_get_contents(__DIR__ . '/schema.sql');
foreach (array_filter(array_map('trim', explode(';', preg_replace('/^--.*$/m', '', $sql)))) as $stmt) db()->exec($stmt);
echo "✓ Tables created\n";

// 3. Categories (first list — edit any time in Admin > Settings > Categories)
$categories = [
    'IT Services'                => ['Software Development', 'Web & App Development', 'IT Support & Networking', 'Digital Marketing'],
    'Co-working & Office Space'  => [],
    'Business Consulting'        => ['Management Consulting', 'HR & Recruitment'],
    'CA, Tax & Accounting'       => ['Chartered Accountant', 'GST & Tax Filing', 'Bookkeeping'],
    'Legal Services'             => [],
    'Finance & Insurance'        => ['Insurance', 'Loans & Investments'],
    'Real Estate'                => [],
    'Interior Design'            => [],
    'Architecture & Construction' => [],
    'Marketing & Advertising'    => ['Branding & Design', 'Printing'],
    'Healthcare & Clinics'       => ['Doctor', 'Dentist', 'Diagnostics', 'Pharmacy'],
    'Education & Training'       => [],
    'Restaurant & Cafe'          => [],
    'Retail & Shopping'          => [],
    'Travel & Tourism'           => [],
    'Manufacturing & Trading'    => [],
    'Beauty & Wellness'          => [],
    'Event Management'           => [],
    'Logistics & Courier'        => [],
    'Other'                      => [],
];
if ((int)q('SELECT COUNT(*) FROM categories')->fetchColumn() === 0) {
    $i = 0;
    foreach ($categories as $parent => $subs) {
        q('INSERT INTO categories (name, slug, sort_order) VALUES (?, ?, ?)', [$parent, slugify($parent), $parent === 'Other' ? 999 : ++$i]);
        $pid = (int)db()->lastInsertId();
        foreach ($subs as $j => $sub) q('INSERT INTO categories (name, slug, parent_id, sort_order) VALUES (?, ?, ?, ?)', [$sub, slugify($sub), $pid, $j]);
    }
    echo "✓ Categories added\n";
}

// 4. Settings
$privacy = <<<TXT
## Who we are
This website is run by Technofra for the Ghanshyam Enclave Commercial Community Society. It lets businesses create a digital business card, list their business in the community directory and search that directory.

## What we collect
- Details you enter in the Get Card form: name, designation, photo, business details, contact details, address and social links.
- Details you enter in the List Business form, including photos and business proof documents.
- Searches made in the directory (keyword, category, city and number of results) and basic technical data such as your IP address.

## How we use it
- Your digital card and approved business listing are public, because that is their purpose.
- Business proof documents and GST numbers are seen only by our admin team and are never shown on public pages.
- We use your contact details to follow up on your requests (for example, a physical card or a listing) and to tell you about your listing's review.
- Search data helps us improve the directory.

## Your choices
You can ask us to correct or delete your card or listing at any time by writing to the office email shown on this site.

## Security
We use HTTPS, captcha and rate limits on forms, and checks on uploaded files. Admin passwords are stored hashed. Data is backed up daily.

## Contact
For any privacy question, write to the society office.
TXT;
$terms = <<<TXT
## Using this website
By creating a digital card or submitting a business listing you confirm that the details are correct, that you are allowed to share them, and that you own or have permission to use any photos and logos you upload.

## Digital cards
Digital cards go live immediately. We may suspend or remove a card that is false, misleading, offensive or that uses someone else's identity.

## Business listings
Listings appear in Search only after our team approves them. We may reject a listing with a reason, and you can correct it and submit again. We may suspend a live listing at any time.

## Your content
You keep ownership of what you submit. You allow us to show it on this website and in share previews.

## No guarantee
We check listings, but we do not guarantee the quality of any business's products or services. Please do your own checks before dealing with any business.

## Changes
We may update these terms. The latest version is always on this page.
TXT;
$defaults = [
    'site_name'      => 'Ghanshyam Enclave',
    // 'badge_text'     => '14 Years of Branding Excellence',
    'hero_eyebrow'   => 'Commercial Community Society',
    'hero_headline'  => 'A connected business community.',
    'hero_image'     => '',
    'privacy_text'   => $privacy,
    'terms_text'     => $terms,
    'office_address' => 'Technofra, Ghanshyam Enclave, Mumbai, Maharashtra',
    'office_phone'   => '+91 00000 00000',
    'office_email'   => 'info@technofra.com',
    'notify_email'   => 'info@technofra.com',
];
foreach ($defaults as $k => $v) q('INSERT IGNORE INTO settings (skey, svalue) VALUES (?, ?)', [$k, $v]);
echo "✓ Settings added\n";

// 5. First admin
if ((int)q('SELECT COUNT(*) FROM admins')->fetchColumn() === 0) {
    $pass = 'Admin@' . random_int(1000, 9999);
    q("INSERT INTO admins (name, email, password_hash, role) VALUES ('Super Admin', 'admin@technofra.com', ?, 'super')", [password_hash($pass, PASSWORD_DEFAULT)]);
    echo "✓ Admin created\n    Email:    admin@technofra.com\n    Password: {$pass}\n    (change it in Admin > Settings > Admin users)\n";
}

// 6. Optional demo data
if ($demo && (int)q('SELECT COUNT(*) FROM businesses')->fetchColumn() === 0) {
    $cat = fn(string $n) => (int)q('SELECT id FROM categories WHERE name = ?', [$n])->fetchColumn() ?: null;
    $hours = json_encode([
        'mon' => ['open' => '09:00', 'close' => '19:00'],
        'tue' => ['open' => '09:00', 'close' => '19:00'],
        'wed' => ['open' => '09:00', 'close' => '19:00'],
        'thu' => ['open' => '09:00', 'close' => '19:00'],
        'fri' => ['open' => '09:00', 'close' => '19:00'],
        'sat' => ['open' => '10:00', 'close' => '16:00'],
        'sun' => null
    ]);
    $samples = [
        ['Enclave Studio (Demo)', 'Rohit Mehta', 'Co-working & Office Space', 'A modern co-working space offering flexible desks, private cabins and meeting rooms for professionals, startups and small teams.', ['Flexible desks', 'Private cabins', 'Meeting rooms', 'High-speed internet', 'Printing support'], '9876543210', 'Shop 8, Ground Floor, Ghanshyam Enclave, Kandivali West', 'Mumbai', '400067'],
        ['Cedar Design Co. (Demo)', 'Anita Shah', 'Interior Design', 'Interior design for offices, shops and homes — from concept to turnkey execution.', ['Office interiors', 'Retail interiors', '3D design', 'Turnkey execution'], '9876500011', 'Office 210, Block A, Ghanshyam Enclave, Kandivali West', 'Mumbai', '400067'],
        ['Blue Oak Advisors (Demo)', 'Vikram Rao', 'Business Consulting', 'Business consulting for growing companies: strategy, finance planning and expansion support.', ['Business strategy', 'Financial planning', 'Growth consulting'], '9876500022', 'Office 405, Block B, Ghanshyam Enclave, Kandivali West', 'Mumbai', '400067'],
    ];
    foreach ($samples as [$name, $owner, $category, $about, $services, $mobile, $address, $city, $pin]) {
        q("INSERT INTO businesses (slug, business_name, owner_name, category_id, about, services, mobile, whatsapp, email, address, city, state, pincode, hours, status, approved_at, consent_at)
           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Maharashtra', ?, ?, 'Live', NOW(), NOW())", [
            slugify($name . ' ' . $city, 100),
            $name,
            $owner,
            $cat($category),
            $about,
            json_encode($services),
            $mobile,
            $mobile,
            'demo+' . slugify($owner) . '@example.com',
            $address,
            $city,
            $pin,
            $hours,
        ]);
    }
    echo "✓ Demo listings added (names end with “(Demo)”; delete them in Admin > Business listings)\n";
}

echo "\nDone. Open " . rtrim(config('app_url') ?: 'http://localhost/Ghanshyam', '/') . "/ and /admin\n";
