<?php
/** Enquiries captured by the contact form and the per-property enquiry panel. */

declare(strict_types=1);

if (!function_exists('enquiry_create')) {
    function enquiry_create(array $data): int
    {
        $stmt = db()->prepare(
            'INSERT INTO enquiries (name, email, phone, subject, message, property_id, source, ip_hash, created_at)
             VALUES (:name, :email, :phone, :subject, :message, :property_id, :source, :ip_hash, :created_at)'
        );
        $stmt->execute([
            ':name'        => $data['name'],
            ':email'       => $data['email'],
            ':phone'       => $data['phone'] ?? '',
            ':subject'     => $data['subject'] ?? '',
            ':message'     => $data['message'] ?? '',
            ':property_id' => $data['property_id'] ?? null,
            ':source'      => $data['source'] ?? 'contact',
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
        return (int) db()->query('SELECT COUNT(*) FROM enquiries WHERE handled = 0')->fetchColumn();
    }
}

if (!function_exists('validate_enquiry')) {
    /** Returns a list of human-readable errors; empty means valid. */
    function validate_enquiry(array $input): array
    {
        $errors = [];

        if (trim((string) ($input['name'] ?? '')) === '') {
            $errors['name'] = 'Please tell us your name.';
        }
        if (!filter_var((string) ($input['email'] ?? ''), FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'A valid email address is required so we can reply.';
        }
        if (mb_strlen(trim((string) ($input['message'] ?? ''))) < 10) {
            $errors['message'] = 'Please give us a little more detail (at least 10 characters).';
        }

        return $errors;
    }
}

if (!function_exists('honeypot_field')) {
    /**
     * A field no person will ever fill in.
     * Hidden from sight and from assistive technology, and skipped by the tab
     * order, so only something filling every input will touch it.
     */
    function honeypot_field(): string
    {
        return '<div aria-hidden="true" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden">'
            . '<label>Company (leave this blank)'
            . '<input type="text" name="company" value="" tabindex="-1" autocomplete="off">'
            . '</label></div>';
    }
}

if (!function_exists('enquiry_guard')) {
    /**
     * Abuse checks for a public enquiry form, run before validation.
     *
     * Returns:
     *   ''        — carry on
     *   'silent'  — a bot; show the success page but store nothing, so it
     *               learns nothing from the difference
     *   anything else — an error message to show the visitor
     */
    function enquiry_guard(string $form): string
    {
        if (trim((string) ($_POST['company'] ?? '')) !== '') {
            return 'silent';
        }

        if (form_submitted_too_fast($form)) {
            return 'silent';
        }

        $wait = throttle_hit('enquiry:' . client_ip_hash(), 5, 3600);
        if ($wait > 0) {
            return 'That is several enquiries in a short time. ' . throttle_wait_message($wait)
                . ' If it is urgent, please call the office.';
        }

        return '';
    }
}
