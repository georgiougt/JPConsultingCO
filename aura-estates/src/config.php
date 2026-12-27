<?php
/**
 * JP Consulting Co — site-wide constants.
 *
 * Everything here is placeholder content pending the client's real details;
 * it is the single place to change them. No secrets live in this file — the
 * admin password hash is kept in the `settings` table (see src/auth.php).
 */

declare(strict_types=1);

$config = [
    'name'       => 'JP Consulting Co',
    'legal'      => 'JP Consulting Co Ltd',
    // Licence / registration number. Blank hides it everywhere; agencies in
    // Cyprus must show theirs, so it has to be filled in before launch.
    'reg'        => '',
    'tagline'    => 'The Pinnacle of Mediterranean Living',
    'phone'      => '+357 25 000 000',
    'phone_href' => '+35725000000',
    // International format, digits only ('35799123456'). Blank hides WhatsApp.
    'whatsapp'   => '',
    'email'      => 'private@jpconsulting.co',
    'address'    => ['28 Oktovriou Avenue 249', 'Olympic Residence', '3035 Limassol'],
    'offices'    => ['Limassol', 'Larnaca', 'London'],

    // Where enquiry notifications go, and the address they are sent from.
    // mail_from MUST be on the site's own domain or SPF will fail and the
    // notifications will be filtered as spam.
    'notify_email' => 'private@jpconsulting.co',
    'mail_from'    => 'no-reply@jpconsulting.co',

    // The one public address of the site, e.g. 'https://www.example.com' (no
    // trailing slash). Until it is set, absolute links follow whatever host the
    // visitor asked for, which lets a forged Host header into emails.
    'origin'     => '',

    // Addresses or CIDR ranges of a CDN / reverse proxy in front of the site.
    // Only then is the visitor's address read from the forwarded headers.
    // Leave empty when visitors reach the server directly.
    'trusted_proxies' => [],

    // Default social share image, used by pages with no picture of their own.
    'og_image'   => 'https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg',

    // Filesystem paths. storage/ and src/ are denied to the web server in .htaccess.
    'db'         => __DIR__ . '/../storage/jpconsulting.sqlite',
    'uploads'    => __DIR__ . '/../uploads',
];

// Settings for one server only (database outside the web root, a staging
// origin…): src/config.local.php returns an array of overrides, git-ignored.
$local = __DIR__ . '/config.local.php';

return is_file($local) ? array_replace($config, (array) require $local) : $config;
