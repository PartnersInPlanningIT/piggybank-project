<?php
/**
 * Account-deleted HTML email template.
 *
 * @var \App\View\AppView $this
 * @var string $firstName
 * @var string $displayName
 * @var string $signatureHtml
 */

$greetingName = trim($displayName) !== '' ? trim($displayName) : trim($firstName);
$greetingName = $greetingName !== '' ? $greetingName : 'there';
?>
<h2>Your account has been deleted</h2>

<p>Hi <?= h($greetingName) ?>,</p>

<p>This email confirms that your Piggy Bank Project learner account has been permanently deleted.</p>

<p>You can create a new account in the future if you would like to start learning again.</p>

<?= $this->element('email_signature', ['signatureHtml' => $signatureHtml ?? '']) ?>
