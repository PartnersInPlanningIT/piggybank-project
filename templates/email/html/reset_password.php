<?php
/**
 * Reset password HTML email template.
 *
 * @var \App\View\AppView $this
 * @var string $resetUrl
 * @var string $firstName
 * @var string $lastName
 * @var string $signatureHtml
 */

$recipientName = trim($firstName . ' ' . $lastName);
$greetingName = $recipientName !== '' ? $recipientName : 'there';
?>
<h2>Reset your account password</h2>

<p>Hi <?= h($greetingName) ?>,</p>

<p>We received a request to reset the password for your account.</p>

<p>
    <?= $this->Html->link('Reset password', $resetUrl, [
        'style' => 'display:inline-block;padding:12px 20px;background:#200986;color:#ffffff;'
            . 'text-decoration:none;border-radius:6px;font-weight:bold;',
        'target' => '_blank',
        'rel' => 'noopener',
    ]) ?>
</p>

<p>
    If the button does not work, copy and paste this link into your browser:<br>
    <a href="<?= h($resetUrl) ?>" style="word-break:break-all"><?= h($resetUrl) ?></a>
</p>

<p>If you did not request a password reset, you can safely ignore this email.</p>

<?= $this->element('email_signature', ['signatureHtml' => $signatureHtml ?? '']) ?>
