<?php
/**
 * @var string $replyMessage
 * @var string $signatureHtml
 */

$signatureHtml = trim((string)($signatureHtml ?? ''));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Response to your enquiry</title>
    <style>
        .email-signature img {
            max-width: 100% !important;
            height: auto !important;
        }

        .email-signature table {
            max-width: 100% !important;
        }
    </style>
</head>
<body style="margin:0;padding:24px;background:#f5f7f8;color:#1c1c2e;font-family:Arial,sans-serif;">
    <table role="presentation" style="width:100%;max-width:640px;margin:0 auto;background:#fff;border-radius:12px;">
        <tr>
            <td style="padding:32px;line-height:1.6;">
                <div class="email-message"><?= nl2br(h($replyMessage)) ?></div>
                <?= $this->element('email_signature', ['signatureHtml' => $signatureHtml]) ?>
            </td>
        </tr>
    </table>
</body>
</html>
