<?php
/**
 * JP Consulting Co — site-wide constants.
 *
 * Everything here is placeholder content pending the client's real details;
 * it is the single place to change them. No secrets live in this file — the
 * admin password hash is kept in the `settings` table (see src/auth.php).
 */

declare(strict_types=1);

return [
    'name'       => 'JP Consulting Co',
    'legal'      => 'JP Consulting Co Ltd',
    'reg'        => '1284/E',
    'tagline'    => 'The Pinnacle of Mediterranean Living',
    'phone'      => '+357 25 000 000',
    'phone_href' => '+35725000000',
    'email'      => 'private@jpconsulting.co',
    'address'    => ['28 Oktovriou Avenue 249', 'Olympic Residence', '3035 Limassol'],
    'offices'    => ['Limassol', 'Larnaca', 'London'],

    // Where enquiry notifications go, and the address they are sent from.
    // mail_from MUST be on the site's own domain or SPF will fail and the
    // notifications will be filtered as spam.
    'notify_email' => 'private@jpconsulting.co',
    'mail_from'    => 'no-reply@jpconsulting.co',

    // Default social share image, used by pages with no picture of their own.
    'og_image'   => 'https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg',

    // Filesystem paths. storage/ and src/ are denied to the web server in .htaccess.
    'db'         => __DIR__ . '/../storage/jpconsulting.sqlite',
    'uploads'    => __DIR__ . '/../uploads',
];
