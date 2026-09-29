<?php
/**
 * Account-deleted plain-text email template.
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
Your account has been deleted
=============================

Hi <?= $greetingName ?>,

This email confirms that your Piggy Bank Project learner account has been permanently deleted.

You can create a new account in the future if you would like to start learning again.
<?php
if ($signatureText !== '') {
    echo "\n", $signatureText, "\n";
}
?>
