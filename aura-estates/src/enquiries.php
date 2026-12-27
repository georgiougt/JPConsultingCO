<?php
/** Enquiries captured by the contact form and the per-property enquiry panel. */

declare(strict_types=1);

if (!function_exists('enquiry_create')) {
    function enquiry_create(array $data): int
    {
        $stmt = db()->prepare(
            'INSERT INTO enquiries (name, email, phone, subject, message, property_id, source, flag, ip_hash, created_at)
             VALUES (:name, :email, :phone, :subject, :message, :property_id, :source, :flag, :ip_hash, :created_at)'
        );
        $stmt->execute([
            ':name'        => $data['name'],
            ':email'       => $data['email'],
            ':phone'       => $data['phone'] ?? '',
            ':subject'     => $data['subject'] ?? '',
            ':message'     => $data['message'] ?? '',
            ':property_id' => $data['property_id'] ?? null,
            ':source'      => $data['source'] ?? 'contact',
            ':flag'        => $data['flag'] ?? '',
            ':ip_hash'     => client_ip_hash(),
            ':created_at'  => now(),
        ]);

        return (int) db()->lastInsertId();
    }
}

if (!function_exists('enquiries_all')) {
    function enquiries_all(?int $handled = null): array
    {
        $sql = 'SELECT e.*, p.ref AS property_ref, p.title AS property_title
                FROM enquiries e
                LEFT JOIN properties p ON p.id = e.property_id';
        $params = [];

        if ($handled !== null) {
            $sql              .= ' WHERE e.handled = :handled';
            $params[':handled'] = $handled;
        }

        $sql .= ' ORDER BY e.created_at DESC';
        $stmt = db()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}

if (!function_exists('enquiry_set_handled')) {
    function enquiry_set_handled(int $id, bool $handled): void
    {
        $stmt = db()->prepare('UPDATE enquiries SET handled = ? WHERE id = ?');
        $stmt->execute([$handled ? 1 : 0, $id]);
    }
}

if (!function_exists('enquiry_delete')) {
    function enquiry_delete(int $id): void
    {
        $stmt = db()->prepare('DELETE FROM enquiries WHERE id = ?');
        $stmt->execute([$id]);
    }
}

if (!function_exists('enquiries_unhandled_count')) {
    function enquiries_unhandled_count(): int
    {
        return (int) db()->query("SELECT COUNT(*) FROM enquiries WHERE handled = 0 AND flag = ''")->fetchColumn();
    }
}

if (!function_exists('validate_enquiry')) {
    /** Returns a list of human-readable errors, by field; empty means valid. */
    function validate_enquiry(array $input): array
    {
        $errors = [];

        if (trim((string) ($input['name'] ?? '')) === '') {
            $errors['name'] = t('form.error_name');
        }
        if (!filter_var((string) ($input['email'] ?? ''), FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = t('form.error_email');
        }
        if (mb_strlen(trim((string) ($input['message'] ?? ''))) < 10) {
            $errors['message'] = t('form.error_message');
        }

        return $errors;
    }
}

if (!function_exists('honeypot_field')) {
    /**
     * A field no person will ever fill in.
     * Hidden by the stylesheet (.form-extra), from assistive technology and
     * from the tab order. The name means nothing to a browser's autofill, which
     * would otherwise complete it for a real visitor.
     */
    function honeypot_field(): string
    {
        return '<div class="form-extra" aria-hidden="true">'
            . '<label>' . e(t('form.leave_blank'))
            . '<input type="text" name="ref_check" value="" tabindex="-1" autocomplete="off">'
            . '</label></div>';
    }
}

if (!function_exists('enquiry_limits')) {
    /** Longest accepted value per field, in characters. */
    function enquiry_limits(): array
    {
        return ['name' => 120, 'email' => 254, 'phone' => 40, 'subject' => 60, 'message' => 5000];
    }
}

if (!function_exists('enquiry_process')) {
    /**
     * Everything a public enquiry form does with a request.
     *
     * A lead is never thrown away. A submission that looks automated, or whose
     * session has expired, is stored with a flag for staff to judge; there is
     * nothing to protect with a hard CSRF stop here, since the form carries no
     * logged-in authority.
     *
     * On success this redirects (so a refresh cannot send twice) and does not
     * return. Otherwise it answers what the page should show.
     *
     * @param  array|null $property the listing being asked about, if any
     * @param  array      $subjects accepted subjects, value => label
     * @param  string     $about    a listing address that no longer exists
     * @return array{input: array<string,string>, errors: array<string,string>, notice: string, sent: bool}
     */
    function enquiry_process(string $form, ?array $property = null, array $subjects = [], string $about = ''): array
    {
        $posted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
        $input  = [];
        foreach (enquiry_limits() as $field => $limit) {
            $value = $posted ? ($_POST[$field] ?? '') : '';
            $value = is_string($value) ? trim(mb_scrub($value, 'UTF-8')) : '';
            if ($field !== 'message') {
                $value = trim(preg_replace('/[\r\n\t\0]+/', ' ', $value) ?? '');
            }
            $input[$field] = mb_substr($value, 0, $limit);
        }
        if ($subjects && !isset($subjects[$input['subject']])) {
            $input['subject'] = $posted ? 'Other' : (string) array_key_first($subjects);
        }

        $state = ['input' => $input, 'errors' => [], 'notice' => '', 'sent' => false];

        if (!$posted) {
            form_opened($form);
            $state['sent'] = isset($_GET['sent']);

            return $state;
        }

        $flag = match (true) {
            trim((string) (is_string($_POST['ref_check'] ?? '') ? $_POST['ref_check'] ?? '' : 'x')) !== '' => 'honeypot',
            form_submitted_too_fast($form) => 'fast',
            !csrf_valid()                  => 'session',
            default                        => '',
        };
        form_opened($form);

        // Two allowances: a loose one on every attempt, so typing mistakes do
        // not count against anyone, and a tighter one on enquiries stored. A
        // fault in the counting must never cost the enquiry itself.
        $who  = client_ip_hash();
        $wait = 0;
        try {
            $wait = throttle_hit('attempt:' . $who, 60, 3600) ?: throttle_wait('enquiry:' . $who, 20, 3600);
        } catch (Throwable $e) {
            error_log('Enquiry throttle skipped: ' . $e->getMessage());
        }
        if ($wait > 0) {
            http_response_code(429);
            $state['notice'] = t('form.throttled', ['wait' => throttle_wait_message($wait)]);

            return $state;
        }

        $state['errors'] = validate_enquiry($input);
        if ($state['errors']) {
            http_response_code(422);

            return $state;
        }

        $enquiry = array_merge($input, ['flag' => $flag, 'source' => $form]);
        if ($property !== null) {
            $enquiry['property_id'] = (int) $property['id'];
            $enquiry['subject']     = $property['ref'] . ' — ' . $property['title'];
        } elseif ($about !== '') {
            $enquiry['subject'] = 'Listing no longer online: ' . mb_substr($about, 0, 120);
        }

        $id = enquiry_create($enquiry);

        try {
            throttle_hit('enquiry:' . $who, 20, 3600);
        } catch (Throwable $e) {
            error_log('Enquiry throttle skipped: ' . $e->getMessage());
        }

        // The privacy page promises old address hashes are erased; nobody may
        // open the admin area for weeks, so it is done here as well.
        try {
            housekeeping();
        } catch (Throwable $e) {
            error_log('Housekeeping skipped: ' . $e->getMessage());
        }

        // Only an unmistakable robot is kept out of the office's inbox.
        if ($flag !== 'honeypot' && !notify_enquiry($enquiry, $property)) {
            db()->prepare('UPDATE enquiries SET notified = 0 WHERE id = ?')->execute([$id]);
        }

        $live = $property !== null && $property['status'] !== 'draft';
        header('Location: ' . url(($live ? '/property/' . $property['slug'] : '/contact') . '?sent=1#enquire'), true, 303);
        exit;
    }
}
