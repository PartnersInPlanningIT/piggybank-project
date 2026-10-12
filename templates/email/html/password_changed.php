<?php
/**
 * Password-changed HTML email template.
 *
 * @var \App\View\AppView $this
 * @var string $firstName
 * @var string $displayName
 * @var string $signatureHtml
 */

$greetingName = trim($displayName) !== '' ? trim($displayName) : trim($firstName);
$greetingName = $greetingName !== '' ? $greetingName : 'there';
?>
<h2>Your account password was changed</h2>

<p>Hi <?= h($greetingName) ?>,</p>

<p>This email confirms that the password for your Piggy Bank Project account was changed.</p>

<p>If you did not make this change, please use the reset-password option immediately.</p>

<?= $this->element('email_signature', ['signatureHtml' => $signatureHtml ?? '']) ?>
