<?php
// Copy to ../../.ashwini_env.php (recommended, outside public_html) or includes/secrets.local.php
return [
    'MAIL_DRIVER'       => 'smtp',
    'SMTP_HOST'         => 'smtp.gmail.com',
    'SMTP_PORT'         => 587,
    'SMTP_SECURE'       => 'tls',
    'SMTP_USER'         => 'your-email@example.com',
    'SMTP_PASS'         => 'your-16-char-app-password',
    'MAIL_FROM_ADDRESS' => 'your-email@example.com',
    'MAIL_FROM_NAME'    => 'Ashwini Logistics Website',
    'MAIL_TO_ADDRESS'   => 'your-email@example.com',
];
