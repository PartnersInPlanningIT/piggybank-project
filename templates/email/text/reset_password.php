<?php
/**
 * Reset password text email template.
 *
 * @var \App\View\AppView $this
 * @var string $resetUrl
 * @var string $firstName
 * @var string $lastName
 * @var string $signatureText
 */

$recipientName = trim($firstName . ' ' . $lastName);
$greetingName = $recipientName !== '' ? $recipientName : 'there';
$signatureText = trim((string)($signatureText ?? ''));
?>
Reset your account password
===========================

Hi <?= $greetingName ?>,

We received a request to reset the password for your account.

Use the link below to reset your password:
<?= $resetUrl ?>

If you did not request a password reset, you can safely ignore this email.
<?php
if ($signatureText !== '') {
    echo "\n", $signatureText, "\n";
}
?>
