<?php
/**
 * Password-changed plain-text email template.
 *
 * @var \App\View\AppView $this
 * @var string $firstName
 * @var string $displayName
 * @var string $signatureText
 */

$greetingName = trim($displayName) !== '' ? trim($displayName) : trim($firstName);
$greetingName = $greetingName !== '' ? $greetingName : 'there';
$signatureText = trim((string)($signatureText ?? ''));
?>
Your account password was changed
=================================

Hi <?= $greetingName ?>,

This email confirms that the password for your Piggy Bank Project account was changed.

If you did not make this change, please use the reset-password option immediately.
<?php
if ($signatureText !== '') {
    echo "\n", $signatureText, "\n";
}
?>
