<?php
/**
 * The enquiry form itself, shared by /contact and every property page. The
 * page around it owns the heading and the thank-you.
 *
 * @var string $action    in-site address the form posts to, with #enquire
 * @var array  $input     from enquiry_process()
 * @var array  $errors    message per field
 * @var string $notice    a message about the whole form (too many attempts)
 * @var array  $subjects  value => label; empty hides the choice
 * @var bool   $compact   one column, for the narrow panel beside a listing
 */
$subjects = $subjects ?? [];
$compact  = $compact ?? false;
$limits   = enquiry_limits();

$label = 'text-[0.65rem] font-semibold uppercase tracking-widest text-stone-600';
$field = 'mt-2 w-full rounded-lg border bg-white px-4 py-3 text-base text-stone-900 outline-none transition-colors focus:ring-1 sm:text-sm ';
$tone  = static fn (string $name): string => isset($errors[$name])
    ? 'border-red-600 focus:border-red-600 focus:ring-red-600'
    : 'border-stone-400 focus:border-brand-600 focus:ring-brand-600';

/** The attributes and message that tie an error to its field. */
$state = static fn (string $name): string => isset($errors[$name])
    ? ' aria-invalid="true" aria-describedby="error-' . $name . '"'
    : '';
$error = static fn (string $name): string => isset($errors[$name])
    ? '<span id="error-' . $name . '" class="mt-1.5 block text-xs font-medium text-red-700">' . e($errors[$name]) . '</span>'
    : '';

$fields = [
    'name'  => ['type' => 'text', 'label' => t('contact.name'), 'autocomplete' => 'name', 'required' => true],
    'email' => ['type' => 'email', 'label' => t('contact.email'), 'autocomplete' => 'email', 'required' => true],
    'phone' => ['type' => 'tel', 'label' => t('contact.phone'), 'autocomplete' => 'tel', 'required' => false],
];
?>
<?php if ($notice !== '' || $errors): ?>
    <p class="mt-5 rounded-lg px-4 py-3 text-sm font-medium <?= $notice !== '' ? 'bg-amber-50 text-amber-900' : 'bg-red-50 text-red-800' ?>"
       role="alert" tabindex="-1" data-form-answer>
        <?= e($notice !== '' ? $notice : t('contact.errors')) ?>
    </p>
<?php endif; ?>

<form method="post" action="<?= e($action) ?>" class="<?= $compact ? 'mt-5' : 'mt-8' ?>" novalidate>
    <?= csrf_field() ?>
    <?= honeypot_field() ?>

    <div class="grid <?= $compact ? 'gap-4' : 'gap-5 sm:grid-cols-2' ?>">
        <?php foreach ($fields as $name => $spec): ?>
            <label class="block">
                <span class="<?= $label ?>">
                    <?= e($spec['label']) ?>
                    <?php if (!$spec['required']): ?>
                        <span class="font-normal normal-case tracking-normal"><?= e(t('contact.optional')) ?></span>
                    <?php endif; ?>
                </span>
                <input type="<?= $spec['type'] ?>" name="<?= $name ?>" value="<?= e($input[$name]) ?>"
                       autocomplete="<?= $spec['autocomplete'] ?>" maxlength="<?= $limits[$name] ?>"
                       <?= $spec['required'] ? 'required' : '' ?><?= $state($name) ?>
                       class="<?= $field . $tone($name) ?>">
                <?= $error($name) ?>
            </label>
        <?php endforeach; ?>

        <?php if ($subjects): ?>
            <label class="block">
                <span class="<?= $label ?>"><?= e(t('contact.subject')) ?></span>
                <select name="subject" class="field cursor-pointer <?= $field . $tone('subject') ?>">
                    <?php foreach ($subjects as $value => $text): ?>
                        <option value="<?= e($value) ?>" <?= $input['subject'] === $value ? 'selected' : '' ?>><?= e($text) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endif; ?>
    </div>

    <label class="block <?= $compact ? 'mt-4' : 'mt-5' ?>">
        <span class="<?= $label ?>"><?= e(t('contact.message')) ?></span>
        <textarea name="message" rows="<?= $compact ? 3 : 6 ?>" required maxlength="<?= $limits['message'] ?>"<?= $state('message') ?>
                  <?= $compact ? '' : 'placeholder="' . e(t('contact.message_placeholder')) . '"' ?>
                  class="<?= $field . $tone('message') ?> placeholder:text-stone-500"><?= e($input['message']) ?></textarea>
        <?= $error('message') ?>
    </label>

    <button type="submit"
            class="mt-5 w-full rounded-full bg-brand-600 px-6 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-700 <?= $compact ? '' : 'sm:mt-7 sm:w-auto sm:px-10 sm:py-4' ?>">
        <?= e(t('contact.submit')) ?>
    </button>

    <p class="mt-4 text-xs leading-relaxed text-stone-600">
        <?= e(t('contact.privacy')) ?>
        <a href="<?= e(url('/privacy')) ?>" class="whitespace-nowrap font-medium text-brand-700 underline underline-offset-2 hover:no-underline"><?= e(t('form.privacy_link')) ?></a>
    </p>
</form>
