<?php
/**
 * Outbound mail.
 *
 * Uses PHP's mail(), which hands off to the host's MTA. That is enough for a
 * handful of enquiry notifications a day, but the messages will only reach the
 * inbox if the domain's DNS is set up — see the deliverability note in README
 * and the checklist in admin/settings.php. Nothing here ever blocks a form
 * submission: the enquiry is already saved before we try to send.
 */

declare(strict_types=1);

if (!function_exists('mail_header_safe')) {
    /**
     * Strip anything that could inject a second header.
     * Names and subjects come from a public form, so they are hostile until
     * proven otherwise.
     */
    function mail_header_safe(string $value, int $limit = 120): string
    {
        $value = str_replace(["\r", "\n", "\0"], ' ', $value);
        $value = trim(preg_replace('/\s+/', ' ', $value) ?? '');

        return mb_substr($value, 0, $limit);
    }
}

if (!function_exists('send_mail')) {
    /** One place that talks to mail(); returns false and logs on failure. */
    function send_mail(string $to, string $subject, string $body, ?string $replyTo = null): bool
    {
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            error_log('Mail not sent: invalid recipient ' . $to);

            return false;
        }

        $from    = (string) site('mail_from');
        $headers = [
            'From'         => '"' . addcslashes((string) site('name'), '"\\') . '" <' . $from . '>',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Transfer-Encoding' => 'quoted-printable',
            'MIME-Version' => '1.0',
            'X-Mailer'     => 'website',
        ];

        if ($replyTo !== null && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
            $headers['Reply-To'] = $replyTo;
        }

        $encoded = [];
        foreach ($headers as $name => $value) {
            $encoded[] = $name . ': ' . mail_header_safe($value, 200);
        }

        // -f sets the envelope sender, which SPF checks against.
        $sent = @mail(
            $to,
            mb_encode_mimeheader(mail_header_safe($subject, 180), 'UTF-8', 'B', "\r\n", 9),
            quoted_printable_encode(str_replace(["\r\n", "\n"], ["\n", "\r\n"], $body)),
            implode("\r\n", $encoded),
            '-f' . $from
        );

        if (!$sent) {
            error_log('Mail not sent to ' . $to . ' — subject: ' . mail_header_safe($subject, 80));
        }

        return (bool) $sent;
    }
}

if (!function_exists('notify_enquiry')) {
    /**
     * Tell the office an enquiry has arrived.
     * Called after the enquiry is stored, so a mail failure loses a
     * notification, never the enquiry itself.
     */
    function notify_enquiry(array $enquiry, ?array $property = null): bool
    {
        $to = (string) site('notify_email');
        if ($to === '') {
            return false;
        }

        $subject = $property !== null
            ? 'Enquiry: ' . $property['ref'] . ' — ' . $property['title']
            : 'Website enquiry: ' . ($enquiry['subject'] ?: 'General');
        if (($enquiry['flag'] ?? '') !== '') {
            $subject = '[Check] ' . $subject;
        }

        $lines = [
            'A new enquiry has come in through the website.',
            '',
            'Name:    ' . $enquiry['name'],
            'Email:   ' . $enquiry['email'],
            'Phone:   ' . ($enquiry['phone'] !== '' ? $enquiry['phone'] : '—'),
            'Subject: ' . ($enquiry['subject'] ?: '—'),
        ];

        if ($property !== null) {
            $lines[] = 'Property: ' . $property['ref'] . ' — ' . $property['title']
                . ' (' . $property['location'] . ')';
            $lines[] = 'Listing:  ' . site_origin() . url('/property/' . $property['slug'], 'en');
        }

        $lines[] = '';
        $lines[] = 'Message:';
        $lines[] = $enquiry['message'];
        $lines[] = '';
        if (($enquiry['flag'] ?? '') !== '') {
            $lines[] = 'Marked [Check]: it was sent unusually quickly or from a page left open for a';
            $lines[] = 'long time. Most are genuine, but look before you reply.';
        }
        $lines[] = 'Reply straight to this email to answer them directly.';
        $lines[] = 'Manage it in the panel: ' . site_origin() . url('/admin/enquiries', 'en');

        return send_mail($to, $subject, implode("\n", $lines), $enquiry['email']);
    }
}
