<?php

/*
 * Server presets for adding a mailbox in the admin. Picking one fills in the
 * IMAP/SMTP settings; every value can still be changed before saving.
 * encryption: ssl (implicit TLS), starttls, or none.
 */
return [
    'hostinger' => [
        'label' => 'Hostinger',
        'imap' => ['host' => 'imap.hostinger.com', 'port' => 993, 'encryption' => 'ssl'],
        'smtp' => ['host' => 'smtp.hostinger.com', 'port' => 465, 'encryption' => 'ssl'],
    ],
    'zoho' => [
        'label' => 'Zoho Mail (zoho.com)',
        'imap' => ['host' => 'imap.zoho.com', 'port' => 993, 'encryption' => 'ssl'],
        'smtp' => ['host' => 'smtp.zoho.com', 'port' => 465, 'encryption' => 'ssl'],
        'hint' => 'Turn on IMAP access in Zoho Mail settings. With two-factor sign-in, use an app-specific password.',
    ],
    'zoho_pro' => [
        'label' => 'Zoho Mail, custom domain (zoho.com)',
        'imap' => ['host' => 'imappro.zoho.com', 'port' => 993, 'encryption' => 'ssl'],
        'smtp' => ['host' => 'smtppro.zoho.com', 'port' => 465, 'encryption' => 'ssl'],
        'hint' => 'For addresses on your own domain. Accounts in the EU or India data centres use zoho.eu or zoho.in instead of zoho.com.',
    ],
    'gmail' => [
        'label' => 'Gmail / Google Workspace',
        'imap' => ['host' => 'imap.gmail.com', 'port' => 993, 'encryption' => 'ssl'],
        'smtp' => ['host' => 'smtp.gmail.com', 'port' => 465, 'encryption' => 'ssl'],
        'hint' => 'Google needs an app password (Google Account → Security → App passwords); your normal password will not work.',
    ],
    'outlook' => [
        'label' => 'Outlook / Microsoft 365',
        'imap' => ['host' => 'outlook.office365.com', 'port' => 993, 'encryption' => 'ssl'],
        'smtp' => ['host' => 'smtp.office365.com', 'port' => 587, 'encryption' => 'starttls'],
        'hint' => 'Microsoft has switched off password sign-in for most accounts, so this may be refused unless your admin allows it.',
    ],
    'yahoo' => [
        'label' => 'Yahoo Mail',
        'imap' => ['host' => 'imap.mail.yahoo.com', 'port' => 993, 'encryption' => 'ssl'],
        'smtp' => ['host' => 'smtp.mail.yahoo.com', 'port' => 465, 'encryption' => 'ssl'],
        'hint' => 'Yahoo needs an app password (Account security → Generate app password).',
    ],
    'icloud' => [
        'label' => 'iCloud Mail',
        'imap' => ['host' => 'imap.mail.me.com', 'port' => 993, 'encryption' => 'ssl'],
        'smtp' => ['host' => 'smtp.mail.me.com', 'port' => 587, 'encryption' => 'starttls'],
        'hint' => 'Use an app-specific password from appleid.apple.com.',
    ],
    'titan' => [
        'label' => 'Titan Mail',
        'imap' => ['host' => 'imap.titan.email', 'port' => 993, 'encryption' => 'ssl'],
        'smtp' => ['host' => 'smtp.titan.email', 'port' => 465, 'encryption' => 'ssl'],
    ],
    'privateemail' => [
        'label' => 'Namecheap Private Email',
        'imap' => ['host' => 'mail.privateemail.com', 'port' => 993, 'encryption' => 'ssl'],
        'smtp' => ['host' => 'mail.privateemail.com', 'port' => 465, 'encryption' => 'ssl'],
    ],
    'custom' => [
        'label' => 'Other (cPanel or any IMAP/SMTP server)',
        'imap' => ['host' => '', 'port' => 993, 'encryption' => 'ssl'],
        'smtp' => ['host' => '', 'port' => 465, 'encryption' => 'ssl'],
        'hint' => 'Your provider lists these under IMAP/SMTP or "mail client" settings. cPanel hosts usually use mail.yourdomain.com.',
    ],
];
