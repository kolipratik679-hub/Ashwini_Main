<?php
/**
 * Ashwini Logistics Solutions - Configuration File
 */

// Define Environment & Base URL
if (!defined('BASE_URL')) {
    // Dynamic detection of HTTP scheme and host
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || ($_SERVER['SERVER_PORT'] ?? 80) == 443) ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    // If inside solutions/ or admin/ subfolder, strip them
    $projectDir = preg_replace('/(\/solutions|\/admin)$/i', '', $scriptDir);
    define('BASE_URL', rtrim($protocol . $host . $projectDir, '/') . '/');
}

// Production Error Handling: log errors silently on live server
if (!empty($_SERVER['HTTP_HOST']) && !in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1'])) {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    error_reporting(E_ALL);
    ini_set('log_errors', '1');
}

// Dynamic Content Overrides from CMS
$siteContentFile = __DIR__ . '/../data/site_content.json';
$siteContent = [];
if (file_exists($siteContentFile)) {
    $rawContent = file_get_contents($siteContentFile);
    $siteContent = json_decode($rawContent, true) ?: [];
}

// Company Contact Info (with CMS override support)
define('SITE_NAME', 'Ashwini Logistics Solutions');
define('SITE_TAGLINE', 'Reliability, Delivered.');
define('SITE_ANNOUNCEMENT', $siteContent['top_announcement'] ?? 'PAN-INDIA STRENGTH. GLOBAL POSSIBILITIES.');
define('TOP_CTA_TEXT', $siteContent['top_cta_text'] ?? 'Let’s talk logistics');
define('CONTACT_PHONE', $siteContent['contact_phone'] ?? '+91 22 4031 2345');
define('CONTACT_PHONE_RAW', $siteContent['contact_phone_raw'] ?? '+912240312345');
define('CONTACT_EMAIL', !empty($siteContent['contact_email']) ? $siteContent['contact_email'] : 'info@ashwinilogistics.in');
define('TRACKING_EMAIL', !empty($siteContent['tracking_email']) ? $siteContent['tracking_email'] : 'tracking@ashwinilogistics.in');
define('OFFICE_ADDRESS', $siteContent['office_address'] ?? 'Shelton Sapphire, CBD Belapur, Navi Mumbai, Maharashtra 400614, India');
define('HELPDESK_HOURS', $siteContent['helpdesk_hours'] ?? 'Mon–Sat, 10:00–19:00 IST');

// Hero Media Settings (Video or Static Image with Poster Fallback)
define('HERO_MEDIA_TYPE', $siteContent['hero_media_type'] ?? 'video');
define('HERO_VIDEO_URL', $siteContent['hero_video_url'] ?? 'assets/images/hero.mp4');
define('HERO_POSTER_URL', $siteContent['hero_poster_url'] ?? 'assets/images/hero-poster.jpg');
define('HERO_IMAGE_URL', $siteContent['hero_image_url'] ?? 'assets/images/heroes/hero-home.jpg');

// Stats (with CMS override support)
define('PROOF_EYEBROW', $siteContent['proof_eyebrow'] ?? 'PROVEN ON THE ROAD');
define('PROOF_HEADING', $siteContent['proof_heading'] ?? 'Big enough to deliver.<br> Committed enough to care.');
define('STAT_VEHICLES', $siteContent['stat_vehicles'] ?? '500+');
define('STAT_VEHICLES_LABEL', $siteContent['stat_vehicles_label'] ?? 'OWNED VEHICLES');
define('STAT_BRANCHES', $siteContent['stat_branches'] ?? '18+');
define('STAT_BRANCHES_LABEL', $siteContent['stat_branches_label'] ?? 'BRANCHES ACROSS INDIA');
define('STAT_EXPERIENCE', $siteContent['stat_experience'] ?? '3+');
define('STAT_EXPERIENCE_LABEL', $siteContent['stat_experience_label'] ?? 'DECADES OF EXPERIENCE');
define('STAT_TRIPS_MONTH', $siteContent['stat_trips_month'] ?? '10,000+');
define('STAT_WAREHOUSE_SQFT', $siteContent['stat_warehouse_sqft'] ?? '400,000+');

// Tracking Configuration (CTYF ERP Portal & Gtropy Fleet GPS)
define('CTYF_PORTAL_URL', 'https://ctyf.co.in/SiteLogin.aspx');
define('GTROPY_PORTAL_URL', 'https://gtropy.com');

// Mailer / SMTP Configuration (loaded from env, ../.ashwini_env.php outside webroot, or includes/secrets.local.php)
$alsSecrets = [];
foreach ([dirname(__DIR__, 2) . '/.ashwini_env.php', __DIR__ . '/secrets.local.php'] as $secretFile) {
    if (is_file($secretFile) && is_readable($secretFile)) {
        $loaded = require $secretFile;
        if (is_array($loaded)) {
            $alsSecrets = $loaded;
            break;
        }
    }
}
$alsEnv = static function (string $key, $default = '') use ($alsSecrets) {
    $val = getenv($key);
    if ($val !== false && $val !== '') {
        return $val;
    }
    return array_key_exists($key, $alsSecrets) ? $alsSecrets[$key] : $default;
};

define('MAIL_DRIVER', $alsEnv('MAIL_DRIVER', 'smtp'));
define('SMTP_HOST', $alsEnv('SMTP_HOST', 'smtp.gmail.com'));
define('SMTP_PORT', (int) $alsEnv('SMTP_PORT', 587));
define('SMTP_SECURE', $alsEnv('SMTP_SECURE', 'tls')); // 'tls' or 'ssl'
define('SMTP_USER', $alsEnv('SMTP_USER', ''));
define('SMTP_PASS', $alsEnv('SMTP_PASS', ''));
define('MAIL_FROM_ADDRESS', $alsEnv('MAIL_FROM_ADDRESS', SMTP_USER));
define('MAIL_FROM_NAME', $alsEnv('MAIL_FROM_NAME', 'Ashwini Logistics Website'));
define('MAIL_TO_ADDRESS', $alsEnv('MAIL_TO_ADDRESS', SMTP_USER));

// Enquiry Log File Path (ensures zero lost leads even when mail server is offline)
define('ENQUIRY_LOG_FILE', __DIR__ . '/../data/enquiries.json');
define('ENQUIRY_CSV_FILE', __DIR__ . '/../data/enquiries.csv');
