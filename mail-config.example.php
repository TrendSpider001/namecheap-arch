<?php
/**
 * Copy this file to mail-config.php and fill in your SMTP details.
 * mail-config.php is blocked from direct web access via .htaccess.
 *
 * Hostinger (hPanel): Emails → pick domain → Manage → Connect Apps & Devices
 * shows the same SMTP values. Username is the full mailbox address.
 */
declare(strict_types=1);

return [
    // Set true on almost all modern hosts — PHP mail() alone usually fails.
    'use_smtp' => true,
    'smtp' => [
        // Hostinger outgoing server (official): TLS on 587
        'host' => 'mail.privateemail.com',
        'port' => 587,
        // Full email address of the mailbox, e.g. info@americanarchstruct.com
        'username' => 'info@americanarchstruct.com',
        'password' => 'YOUR_MAILBOX_PASSWORD',
        'encryption' => 'tls',
    ],
    // Usually the same mailbox you send as (must exist in Hostinger Email)
    'from_email' => 'info@americanarchstruct.com',
    // Where contact form messages are delivered (defaults to info@americanarchstruct.com in mail scripts if omitted)
    'to_email' => 'info@americanarchstruct.com',
];
