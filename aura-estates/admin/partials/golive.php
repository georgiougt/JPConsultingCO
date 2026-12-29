<?php
/** What still stands between this installation and a public launch. */

declare(strict_types=1);

if (!function_exists('mail_domain')) {
    /** The part of an address or host that a domain's owner controls, 'example.com'. */
    function mail_domain(string $address): string
    {
        $host = strtolower(substr((string) strrchr('@' . $address, '@'), 1));

        return preg_replace('/^www\./', '', $host) ?? $host;
    }
}

if (!function_exists('demo_listings_count')) {
    /**
     * Listings that came with the site: still under a sample reference and
     * title, or still showing a stock photograph.
     */
    function demo_listings_count(): int
    {
        $samples = [
            'REM-1042' => 'Villa Thalassa', 'REM-0987' => 'Casa Aphrodite', 'REM-1121' => 'The Olive Residence',
            'REM-1160' => 'Marina Penthouse 21', 'REM-1014' => 'Villa Kyrenia Sands', 'REM-1188' => 'Cape Greco House',
            'REM-1203' => 'Aphrodite Hills Fairway Villa', 'REM-1210' => 'Old Town Townhouse',
            'REM-1215' => 'Mackenzie Beach Apartment', 'REM-2001' => 'Marina Apartment, Long Let',
            'REM-2008' => 'Germasogeia Family Villa', 'REM-2014' => 'Kato Paphos Seafront Flat',
            'REM-2019' => 'Protaras Summer House',
        ];

        $count = 0;
        foreach (db()->query('SELECT ref, title, image FROM properties')->fetchAll() as $row) {
            if (($samples[$row['ref']] ?? null) === $row['title'] || str_contains($row['image'], 'images.pexels.com')) {
                $count++;
            }
        }

        return $count;
    }
}

if (!function_exists('last_backup_time')) {
    /** When bin/backup.php last finished, or null. */
    function last_backup_time(): ?int
    {
        $folders = glob(dirname((string) site('db')) . '/backups/[0-9]*', GLOB_ONLYDIR) ?: [];
        $times   = array_filter(array_map('filemtime', array_filter(
            $folders,
            static fn (string $folder): bool => !str_ends_with($folder, '.partial')
        )));

        return $times ? max($times) : null;
    }
}

if (!function_exists('golive_checks')) {
    /**
     * Live answers, not reminders: each line reads the thing it is about.
     *
     * @return array<int, array{ok: bool, text: string, must: bool}>
     *         must: false for what may stay as it is
     */
    function golive_checks(): array
    {
        $origin = rtrim((string) site('origin'), '/');
        $domain = mail_domain((string) parse_url($origin, PHP_URL_HOST));
        $config = 'src/config.php';

        $check = static fn (bool $ok, string $good, string $bad, bool $must = true): array
            => ['ok' => $ok, 'text' => $ok ? $good : $bad, 'must' => $must];
        $ours  = static fn (string $address): bool => $domain !== ''
            && ($address === $domain || str_ends_with($address, '.' . $domain) || str_ends_with($domain, '.' . $address));

        $checks = [
            $check(
                !auth_password_is_first(),
                'The administrator password has been changed.',
                'The panel still has the password it was set up with. Choose your own on this page.'
            ),
            $check(
                str_starts_with($origin, 'https://') && $domain !== '',
                "The site's address is set: {$origin}.",
                $origin === ''
                    ? "The site's address is not set. Enter it as 'origin' in {$config}; until then links in emails and for search engines follow whatever address the visitor typed."
                    : "The site's address, {$origin}, must start with https://. Correct 'origin' in {$config}."
            ),
            $check(
                request_is_https(),
                'You are using the site over HTTPS.',
                'You are using the site without HTTPS. Switch the certificate on at the hosting company, then enable the redirect at the top of .htaccess.'
            ),
        ];
        if ($domain !== '') {
            $host     = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
            $checks[] = $check(
                $host === strtolower((string) parse_url($origin, PHP_URL_HOST)),
                'You are using the site at that address.',
                "You are using the site at {$host}, not at the address that is set. That is fine while testing."
            );
        }

        $phone  = (string) site('phone');
        $email  = (string) site('email');
        $notify = (string) site('notify_email');
        $from   = (string) site('mail_from');

        $checks[] = $check(
            trim((string) site('reg')) !== '',
            'The registration number is shown: ' . site('reg') . '.',
            "The registration number is missing. Estate agents in Cyprus must show theirs: 'reg' in {$config}."
        );
        $checks[] = $check(
            $phone !== '' && !str_contains(preg_replace('/\D+/', '', $phone) ?? '', '000000'),
            "Telephone: {$phone}.",
            "The telephone number, {$phone}, is a placeholder: 'phone' and 'phone_href' in {$config}."
        );
        $checks[] = $check(
            preg_replace('/\D+/', '', $phone) === preg_replace('/\D+/', '', (string) site('phone_href')),
            'Tapping the telephone number dials the number shown.',
            "Tapping the telephone number dials a different one: make 'phone_href' match 'phone' in {$config}."
        );
        $checks[] = $check(
            $email !== 'private@realestatemarket.cy' || $ours(mail_domain($email)),
            "Public email: {$email}.",
            "The public email, {$email}, is the sample one: 'email' in {$config}."
        );
        $checks[] = $check(
            filter_var($notify, FILTER_VALIDATE_EMAIL) && ($notify !== 'private@realestatemarket.cy' || $ours(mail_domain($notify))),
            "Enquiries are emailed to {$notify}.",
            "Enquiries are emailed to {$notify}, the sample address: 'notify_email' in {$config}."
        );
        $checks[] = $check(
            $ours(mail_domain($from)),
            "Email is sent from {$from}, on the site's own domain.",
            "Email is sent from {$from}, which " . ($domain === '' ? 'cannot be checked until the address above is set' : "is not on {$domain}")
                . ". It has to be on the site's own domain or enquiries end up as spam: 'mail_from' in {$config}."
        );

        $unsent   = (int) db()->query('SELECT COUNT(*) FROM enquiries WHERE notified = 0 AND handled = 0')->fetchColumn();
        $checks[] = $check(
            $unsent === 0,
            'No open enquiry is waiting without its email.',
            $unsent . ($unsent === 1 ? ' open enquiry' : ' open enquiries') . ' could not be emailed to the office. The server cannot send mail; ask the hosting company.'
        );

        $demo     = demo_listings_count();
        $checks[] = $check(
            $demo === 0,
            'No sample listings or stock photographs among the properties.',
            $demo . ($demo === 1 ? ' property is a sample or shows' : ' properties are samples or show') . ' a stock photograph. Replace or delete them.'
        );

        $backup   = last_backup_time();
        $checks[] = $check(
            $backup !== null && $backup > time() - 2 * 86400,
            'Last backup: ' . ($backup !== null ? date('j F Y, H:i', $backup) : '') . '.',
            ($backup === null ? 'There is no backup.' : 'The last backup is from ' . date('j F Y', $backup) . '.')
                . ' Run "php bin/backup.php" every night (Cron Jobs in the hosting panel), and copy storage/backups off the server.'
        );

        $limit    = upload_limit();
        $checks[] = $check(
            function_exists('imagecreatefromjpeg') && function_exists('imagewebp') && is_writable((string) site('uploads')),
            'Photographs can be uploaded and processed.',
            is_writable((string) site('uploads'))
                ? 'Photographs cannot be processed: ask the hosting company to switch on PHP\'s GD extension, with WebP.'
                : 'Photographs cannot be saved: the uploads folder is not writable.'
        );
        $checks[] = $check(
            $limit >= 10 * 1024 * 1024,
            'Photographs of up to ' . upload_size_label($limit) . ' are accepted.',
            'Photographs over ' . upload_size_label($limit) . ' are refused by the server, which is too little for a modern phone. Raise upload_max_filesize and post_max_size in the hosting panel.'
        );
        $checks[] = $check(
            trim((string) site('whatsapp')) !== '',
            'WhatsApp: ' . site('whatsapp') . '.',
            "No WhatsApp number, so its button is hidden. Optional: 'whatsapp' in {$config}.",
            false
        );

        return $checks;
    }
}
